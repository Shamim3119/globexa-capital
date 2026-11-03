import {
    useCallback,
    useEffect,
    useRef,
    useState,
} from "react";

import {
    IconMessageCircle,
    IconX,
    IconSend,
    IconRefresh,
    IconChevronUp,
} from "@tabler/icons-react";

import { useAuth } from "../../context/AuthContext";
import chatService from "../../services/chatService";

import "./SupportChat.css";

const POLL_INTERVAL = 5000;
const PRESENCE_POLL_INTERVAL = 15000;

export default function SupportChat() {
    const { user } = useAuth();

    const [open, setOpen] = useState(false);
    const [messages, setMessages] = useState([]);
    const [unreadCount, setUnreadCount] = useState(0);
    const [message, setMessage] = useState("");
    const [loading, setLoading] = useState(false);
    const [sending, setSending] = useState(false);
    const [error, setError] = useState("");
    const [hasMore, setHasMore] = useState(false);
    const [loadingOlder, setLoadingOlder] = useState(false);
    const [adminOnline, setAdminOnline] = useState(false);

    const bottomRef = useRef(null);
    const openRef = useRef(false);
    const mountedRef = useRef(false);
    const requestInProgress = useRef(false);
    const messageIdsRef = useRef("");

    useEffect(() => {
        openRef.current = open;
    }, [open]);

    const scrollToBottom = useCallback((behavior = "smooth") => {
        bottomRef.current?.scrollIntoView({
            behavior,
            block: "end",
        });
    }, []);

    const refreshUnread = useCallback(async () => {
        try {
            const result = await chatService.getUnreadCount();

            if (mountedRef.current) {
                setUnreadCount(Number(result.unread_count || 0));
            }
        } catch (err) {
            console.error("Chat unread count error:", err);
        }
    }, []);

    const markMessagesRead = useCallback(async () => {
        try {
            await chatService.markAsRead();

            if (mountedRef.current) {
                setUnreadCount(0);
            }
        } catch (err) {
            console.error("Chat mark read error:", err);
        }
    }, []);

    const loadMessages = useCallback(async (showLoader = false) => {
        if (requestInProgress.current) return;

        requestInProgress.current = true;

        if (showLoader) {
            setLoading(true);
        }

        try {
            const result = await chatService.getMessages();

            if (!mountedRef.current) return;

            const incoming = result.data || [];

            const incomingIds = incoming.map((item) => item.id).join(",");

            const changed = incomingIds !== messageIdsRef.current;

            messageIdsRef.current = incomingIds;

            setMessages((previous) => {
                if (previous.length > incoming.length) {
                    const merged = new Map();

                    previous.forEach((item) => merged.set(item.id, item));
                    incoming.forEach((item) => merged.set(item.id, item));

                    return Array.from(merged.values())
                        .sort((a, b) => a.id - b.id);
                }

                return incoming;
            });

            setHasMore(result.has_more || false);
            setError("");

            if (openRef.current) {
                const unread = incoming.some(
                    (item) =>
                        item.sender_type === "admin" &&
                        !item.read_at
                );

                if (unread) {
                    await markMessagesRead();
                }

                if (changed) {
                    setTimeout(() => scrollToBottom(), 100);
                }
            }
        } catch (err) {
            if (mountedRef.current) {
                setError(
                    err.response?.data?.message ||
                    "Unable to load chat messages."
                );
            }
        } finally {
            requestInProgress.current = false;

            if (mountedRef.current) {
                setLoading(false);
            }
        }
    }, [markMessagesRead, scrollToBottom]);

    const loadOlderMessages = async () => {
        if (loadingOlder || !hasMore || messages.length === 0) {
            return;
        }

        setLoadingOlder(true);

        try {
            const oldestId = messages[0].id;

            const result = await chatService.getMessages(oldestId);

            if (!mountedRef.current) return;

            setMessages((previous) => {
                const merged = new Map();

                result.data.forEach((item) => {
                    merged.set(item.id, item);
                });

                previous.forEach((item) => {
                    merged.set(item.id, item);
                });

                return Array.from(merged.values())
                    .sort((a, b) => a.id - b.id);
            });

            setHasMore(result.has_more || false);
        } catch (err) {
            setError(
                err.response?.data?.message ||
                "Unable to load older messages."
            );
        } finally {
            if (mountedRef.current) {
                setLoadingOlder(false);
            }
        }
    };

    useEffect(() => {
        mountedRef.current = true;

        if (!user?.id) {
            return () => {
                mountedRef.current = false;
            };
        }

        refreshUnread();

        const interval = setInterval(() => {
            if (document.hidden) return;

            if (openRef.current) {
                loadMessages();
            } else {
                refreshUnread();
            }
        }, POLL_INTERVAL);

        return () => {
            mountedRef.current = false;
            clearInterval(interval);
        };
    }, [user?.id, refreshUnread, loadMessages]);

    // Check admin presence only while the chat window is open.
    useEffect(() => {
        if (!open || !user?.id) {
            setAdminOnline(false);
            return;
        }

        let cancelled = false;
        let inProgress = false;

        const refreshPresence = async () => {
            if (cancelled || inProgress || document.hidden) return;
            inProgress = true;

            try {
                const result = await chatService.getAdminPresence();
                if (!cancelled) {
                    setAdminOnline(result.success === true && result.data?.online === true);
                }
            } catch (err) {
                if (!cancelled) {
                    setAdminOnline(false);
                    console.error("Admin presence error:", err);
                }
            } finally {
                inProgress = false;
            }
        };

        const onVisibilityChange = () => {
            if (!document.hidden) refreshPresence();
        };

        refreshPresence();
        const interval = setInterval(refreshPresence, PRESENCE_POLL_INTERVAL);
        document.addEventListener("visibilitychange", onVisibilityChange);

        return () => {
            cancelled = true;
            clearInterval(interval);
            document.removeEventListener("visibilitychange", onVisibilityChange);
        };
    }, [open, user?.id]);

    const openChat = async () => {
        setOpen(true);
        openRef.current = true;
        setError("");

        await loadMessages(true);
        await markMessagesRead();
    };

    const closeChat = () => {
        setOpen(false);
        openRef.current = false;
    };

    const handleSend = async (event) => {
        event.preventDefault();

        const text = message.trim();

        if (!text || sending) return;

        setSending(true);
        setError("");

        try {
            const result = await chatService.sendMessage(text);

            if (!result.success) {
                throw new Error(
                    result.message || "Message could not be sent."
                );
            }

            setMessage("");

            await loadMessages();

            setTimeout(() => scrollToBottom(), 100);
        } catch (err) {
            setError(
                err.response?.data?.message ||
                err.message ||
                "Unable to send message."
            );
        } finally {
            setSending(false);
        }
    };

    const formatTime = (date) => {
        if (!date) return "";

        return new Date(date).toLocaleString("en-BD", {
            day: "2-digit",
            month: "short",
            hour: "2-digit",
            minute: "2-digit",
        });
    };

    if (!user?.id) return null;

    return (
        <div className="gx-support-chat">
            {!open && (
                <button
                    type="button"
                    className="gx-chat-floating-button"
                    onClick={openChat}
                    aria-label="Open support chat"
                >
                    <IconMessageCircle size={28} stroke={2} />

                    {unreadCount > 0 && (
                        <span className="gx-chat-unread-badge">
                            {unreadCount > 99 ? "99+" : unreadCount}
                        </span>
                    )}
                </button>
            )}

            {open && (
                <section
                    className="gx-chat-window"
                    aria-label="Globexa Capital Support Chat"
                >
                    <div className="gx-chat-header">
                        <div className="gx-chat-header-info">
                            <div className="gx-chat-header-icon">
                                <IconMessageCircle size={23} />
                            </div>

                            <div>
                                <strong>Globexa Support</strong>

                                <div className="gx-chat-header-subtitle">
                                    <span
                                        role="status"
                                        aria-label={adminOnline ? "Support online" : "Support offline"}
                                    >
                                        <span aria-hidden="true">{adminOnline ? "🟢" : "⚫"}</span>{" "}
                                        {adminOnline ? "Online" : "Offline"}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div className="gx-chat-header-actions">
                            <button
                                type="button"
                                onClick={() => loadMessages(true)}
                                title="Refresh messages"
                            >
                                <IconRefresh size={19} />
                            </button>

                            <button
                                type="button"
                                onClick={closeChat}
                                title="Close chat"
                            >
                                <IconX size={21} />
                            </button>
                        </div>
                    </div>

                    <div className="gx-chat-message-list">
                        {loading && messages.length === 0 && (
                            <div className="gx-chat-info">
                                Loading conversation...
                            </div>
                        )}

                        {hasMore && (
                            <div className="gx-chat-load-older">
                                <button
                                    type="button"
                                    onClick={loadOlderMessages}
                                    disabled={loadingOlder}
                                >
                                    <IconChevronUp size={16} />

                                    {loadingOlder
                                        ? "Loading..."
                                        : "Load older messages"}
                                </button>
                            </div>
                        )}

                        {!loading && messages.length === 0 && (
                            <div className="gx-chat-welcome">
                                <IconMessageCircle size={44} />

                                <h5>Welcome to Globexa Support</h5>

                                <p>
                                    How can we help you today?
                                    Send us a message.
                                </p>
                            </div>
                        )}

                        {messages.map((item) => {
                            const isClient =
                                item.sender_type === "client";

                            return (
                                <div
                                    key={item.id}
                                    className={`gx-chat-message-row ${
                                        isClient ? "mine" : "support"
                                    }`}
                                >
                                    <div className="gx-chat-message-bubble">
                                        <div className="gx-chat-message-text">
                                            {item.message}
                                        </div>

                                        <div className="gx-chat-message-time">
                                            {formatTime(item.created_at)}

                                            {isClient && (
                                                <span>
                                                    {" · "}
                                                    {item.read_at
                                                        ? "Read"
                                                        : "Sent"}
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            );
                        })}

                        <div ref={bottomRef} />
                    </div>

                    {error && (
                        <div className="gx-chat-error">
                            {error}
                        </div>
                    )}

                    <form
                        className="gx-chat-footer"
                        onSubmit={handleSend}
                    >
                        <input
                            type="text"
                            value={message}
                            onChange={(event) =>
                                setMessage(event.target.value)
                            }
                            placeholder="Type your message..."
                            maxLength={5000}
                            disabled={sending}
                        />

                        <button
                            type="submit"
                            disabled={!message.trim() || sending}
                            title="Send message"
                        >
                            <IconSend size={21} />
                        </button>
                    </form>
                </section>
            )}
        </div>
    );
}