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
    IconPaperclip,
} from "@tabler/icons-react";

import { useAuth } from "../../context/AuthContext";
import chatService from "../../services/chatService";

import "./SupportChat.css";

const POLL_INTERVAL = 5000;
const PRESENCE_POLL_INTERVAL = 15000;
// Step 31.6.8.4: Browser tab unread notification
const CHAT_BROWSER_TITLE = "Globexa Capital";
const TYPING_POLL_INTERVAL = 2000;
const TYPING_SIGNAL_INTERVAL = 2000;
const TYPING_IDLE_TIMEOUT = 3000;

export default function SupportChat() {
    const { user } = useAuth();

    const [open, setOpen] = useState(false);
    const [messages, setMessages] = useState([]);
    const [unreadCount, setUnreadCount] = useState(0);
    const [message, setMessage] = useState("");
    const [loading, setLoading] = useState(false);
    const [sending, setSending] = useState(false);
    // Step 31: Attachment upload
    const [uploadingAttachment, setUploadingAttachment] = useState(false);
    const [uploadProgress, setUploadProgress] = useState(0);
    const [uploadFileName, setUploadFileName] = useState("");
    const [uploadProcessing, setUploadProcessing] = useState(false);

    const fileInputRef = useRef(null);

    const [error, setError] = useState("");
    const [hasMore, setHasMore] = useState(false);
    const [loadingOlder, setLoadingOlder] = useState(false);
    const [adminStatus, setAdminStatus] = useState("Offline");
    const [supportIsTyping, setSupportIsTyping] = useState(false);

    const bottomRef = useRef(null);
    const openRef = useRef(false);
    const mountedRef = useRef(false);
    const requestInProgress = useRef(false);
    const messageIdsRef = useRef("");
    const lastTypingSignalRef = useRef(0);
    const typingActiveRef = useRef(false);
    const typingIdleTimerRef = useRef(null);


    // Step 31.6.7.3: Secure attachment preview
    const [previewFile, setPreviewFile] = useState(null);
    const [previewLoading, setPreviewLoading] = useState(false);
    const [previewError, setPreviewError] = useState("");

    const previewUrlRef = useRef(null);

    useEffect(() => {
        openRef.current = open;
    }, [open]);


    // Step 31.6.8.4: Synchronize browser title with unread messages
    useEffect(() => {
        const count = Number(unreadCount || 0);

        if (!user?.id || count <= 0) {
            document.title = CHAT_BROWSER_TITLE;
            return;
        }

        document.title = `(${count > 99 ? "99+" : count}) ${CHAT_BROWSER_TITLE}`;

    }, [unreadCount, user?.id]);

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

    // Step 31.6.8.3.2: Chat polling and browser visibility synchronization
    useEffect(() => {
        mountedRef.current = true;

        if (!user?.id) {
            return () => {
                mountedRef.current = false;
            };
        }

        const refreshChat = () => {
            if (document.hidden) return;

            if (openRef.current) {
                loadMessages();
            } else {
                refreshUnread();
            }
        };

        // Initial unread count
        refreshUnread();

        // Normal polling
        const interval = setInterval(refreshChat, POLL_INTERVAL);

        // Refresh immediately when browser tab becomes visible
        const handleVisibilityChange = () => {
            if (!document.hidden) {
                refreshChat();
            }
        };

        document.addEventListener(
            "visibilitychange",
            handleVisibilityChange
        );

        return () => {
            mountedRef.current = false;

            clearInterval(interval);

            document.removeEventListener(
                "visibilitychange",
                handleVisibilityChange
            );
        };
    }, [user?.id, refreshUnread, loadMessages]);

    // Release preview URL when component unmounts
    useEffect(() => {
        return () => {
            if (previewUrlRef.current) {
                URL.revokeObjectURL(previewUrlRef.current);
                previewUrlRef.current = null;
            }
        };
    }, []);

    // Check admin presence only while the chat window is open.
    useEffect(() => {
        if (!open || !user?.id) {
            setAdminStatus("Offline");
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
                    const status = result.data?.status;

                    if (
                        result.success === true &&
                        ["Online", "Away", "Offline"].includes(status)
                    ) {
                        setAdminStatus(status);
                    } else {
                        setAdminStatus("Offline");
                    }
                }
            } catch (err) {
                if (!cancelled) {
                    setAdminStatus("Offline");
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

    // Poll support typing status only while the chat is open.
    useEffect(() => {
        if (!open || !user?.id) {
            setSupportIsTyping(false);
            return;
        }

        let cancelled = false;
        let inProgress = false;

        const refreshSupportTyping = async () => {
            if (cancelled || inProgress || document.hidden) return;
            inProgress = true;
            try {
                const result = await chatService.getTypingStatus();
                if (!cancelled) {
                    setSupportIsTyping(
                        result.success === true && result.data?.typing === true
                    );
                }
            } catch (err) {
                if (!cancelled) {
                    setSupportIsTyping(false);
                    console.error("Support typing status error:", err);
                }
            } finally {
                inProgress = false;
            }
        };

        const onVisibilityChange = () => {
            if (!document.hidden) refreshSupportTyping();
        };

        refreshSupportTyping();
        const interval = setInterval(refreshSupportTyping, TYPING_POLL_INTERVAL);
        document.addEventListener("visibilitychange", onVisibilityChange);

        return () => {
            cancelled = true;
            clearInterval(interval);
            document.removeEventListener("visibilitychange", onVisibilityChange);
        };
    }, [open, user?.id]);

    const stopClientTyping = useCallback(() => {
        if (typingIdleTimerRef.current) {
            clearTimeout(typingIdleTimerRef.current);
            typingIdleTimerRef.current = null;
        }
        if (!typingActiveRef.current) return;
        typingActiveRef.current = false;
        lastTypingSignalRef.current = 0;
        chatService.updateTyping(false).catch((err) => {
            console.error("Stop client typing error:", err);
        });
    }, []);

    const handleMessageChange = (event) => {
        const value = event.target.value;
        setMessage(value);

        if (!value.trim()) {
            stopClientTyping();
            return;
        }

        if (typingIdleTimerRef.current) {
            clearTimeout(typingIdleTimerRef.current);
        }
        typingIdleTimerRef.current = setTimeout(stopClientTyping, TYPING_IDLE_TIMEOUT);

        const now = Date.now();
        if (!typingActiveRef.current || now - lastTypingSignalRef.current >= TYPING_SIGNAL_INTERVAL) {
            typingActiveRef.current = true;
            lastTypingSignalRef.current = now;
            chatService.updateTyping(true).catch((err) => {
                console.error("Client typing signal error:", err);
            });
        }
    };

    // Clear timers on unmount; backend typing status also expires automatically.
    useEffect(() => () => {
        if (typingIdleTimerRef.current) {
            clearTimeout(typingIdleTimerRef.current);
        }
    }, []);

    const openChat = async () => {
        setOpen(true);
        openRef.current = true;
        setError("");

        await loadMessages(true);
        await markMessagesRead();
    };

    const closeChat = () => {
        stopClientTyping();
        setSupportIsTyping(false);
        setOpen(false);
        openRef.current = false;
    };

    const handleSend = async (event) => {
        event.preventDefault();

        const text = message.trim();

        if (!text || sending) return;

        stopClientTyping();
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

 
    // Step 31.6.7.2: Attachment upload with progress bar
    const handleAttachmentUpload = async (event) => {
        const file = event.target.files?.[0];

        if (!file || uploadingAttachment) return;

        const allowedExtensions = [
            "jpg", "jpeg", "png", "webp",
            "pdf", "doc", "docx", "xls", "xlsx",
        ];

        const extension = file.name
            .split(".")
            .pop()
            ?.toLowerCase();

        if (!allowedExtensions.includes(extension)) {
            setError("Unsupported file type.");
            event.target.value = "";
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            setError("Maximum attachment size is 10 MB.");
            event.target.value = "";
            return;
        }

        setUploadingAttachment(true);
        setUploadProgress(0);
        setUploadFileName(file.name);
        setUploadProcessing(false);
        setError("");

        try {
            const result = await chatService.uploadAttachment(
                file,
                (percent) => {
                    if (!mountedRef.current) return;

                    setUploadProgress(percent);

                    if (percent >= 100) {
                        setUploadProcessing(true);
                    }
                }
            );

            if (!result.success) {
                throw new Error(
                    result.message || "Attachment upload failed."
                );
            }

            await loadMessages();

            setTimeout(() => scrollToBottom(), 100);

        } catch (err) {
            if (mountedRef.current) {
                setError(
                    err.response?.data?.message ||
                    err.message ||
                    "Unable to upload attachment."
                );
            }

        } finally {
            if (mountedRef.current) {
                setUploadingAttachment(false);
                setUploadProgress(0);
                setUploadFileName("");
                setUploadProcessing(false);
            }

            event.target.value = "";
        }
    };

    // Step 31: Secure attachment download
    const handleAttachmentDownload = async (attachment) => {
        try {
            setError("");

            const blob = await chatService.downloadAttachment(attachment.id);

            const url = window.URL.createObjectURL(blob);

            const link = document.createElement("a");
            link.href = url;
            link.download = attachment.original_name || "attachment";
            document.body.appendChild(link);
            link.click();
            link.remove();

            // Release the temporary browser URL.
            setTimeout(() => {
                window.URL.revokeObjectURL(url);
            }, 1000);

        } catch (err) {
            setError(
                err.response?.data?.message ||
                "Unable to download attachment."
            );
        }
    };

    // Step 31.6.7.3: Identify previewable files
    const getPreviewType = (attachment) => {
        const filename = attachment.original_name || "";

        const extension = filename
            .split(".")
            .pop()
            ?.toLowerCase();

        if (["jpg", "jpeg", "png", "webp"].includes(extension)) {
            return "image";
        }

        if (extension === "pdf") {
            return "pdf";
        }

        return null;
    };

    // Open secure attachment preview
    const handleAttachmentPreview = async (attachment) => {
        const type = getPreviewType(attachment);

        if (!type || previewLoading) return;

        setPreviewLoading(true);
        setPreviewError("");

        try {
            // Reuse existing authenticated download API
            const blob = await chatService.downloadAttachment(attachment.id);

            // Revoke previous preview URL
            if (previewUrlRef.current) {
                URL.revokeObjectURL(previewUrlRef.current);
                previewUrlRef.current = null;
            }

            // Use a known MIME type for browser rendering
            const mimeTypes = {
                jpg: "image/jpeg",
                jpeg: "image/jpeg",
                png: "image/png",
                webp: "image/webp",
                pdf: "application/pdf",
            };

            const extension = (attachment.original_name || "")
                .split(".")
                .pop()
                ?.toLowerCase();

            const previewBlob = new Blob(
                [blob],
                {
                    type: mimeTypes[extension] || blob.type,
                }
            );

            const url = URL.createObjectURL(previewBlob);

            previewUrlRef.current = url;

            setPreviewFile({
                name: attachment.original_name || "Attachment",
                url,
                type,
            });

        } catch (err) {
            console.error("Attachment preview error:", err);

            setPreviewError(
                err.response?.data?.message ||
                "Unable to preview attachment."
            );

        } finally {
            setPreviewLoading(false);
        }
    };

    // Close preview and release temporary URL
    const closeAttachmentPreview = () => {
        setPreviewFile(null);
        setPreviewError("");

        if (previewUrlRef.current) {
            URL.revokeObjectURL(previewUrlRef.current);
            previewUrlRef.current = null;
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

    const formatFileSize = (bytes) => {
        const size = Number(bytes || 0);

        if (size < 1024) {
            return `${size} B`;
        }

        if (size < 1024 * 1024) {
            return `${(size / 1024).toFixed(1)} KB`;
        }

        return `${(size / (1024 * 1024)).toFixed(2)} MB`;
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
                                        aria-label={`Support ${adminStatus.toLowerCase()}`}
                                    >
                                        <span aria-hidden="true">
                                            {adminStatus === "Online"
                                                ? "🟢"
                                                : adminStatus === "Away"
                                                ? "🟡"
                                                : "⚫"}
                                        </span>{" "}
                                        {adminStatus}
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

                                    {/* Display text only for normal messages */}
                                    {item.message && (
                                        item.message !== "Attachment" ||
                                        !item.attachments?.length
                                    ) && (
                                        <div className="gx-chat-message-text">
                                            {item.message}
                                        </div>
                                    )}

                                    {/* Step 31: Display attachments */}
                                    {Array.isArray(item.attachments) &&
                                        item.attachments.length > 0 && (
                                            <div className="gx-chat-attachments">

                                                {item.attachments.map((attachment) => (
                                                    <div
                                                        key={attachment.id}
                                                        className="gx-chat-attachment-item"
                                                    >
                                                        <div className="gx-chat-attachment-info">
                                                            <span aria-hidden="true">📎</span>

                                                            <div className="gx-chat-attachment-details">
                                                                <strong>
                                                                    {attachment.original_name}
                                                                </strong>

                                                                <small>
                                                                    {formatFileSize(attachment.file_size)}
                                                                </small>
                                                            </div>
                                                        </div>

                                                        <div className="gx-chat-attachment-actions">

                                                            {getPreviewType(attachment) && (
                                                                <button
                                                                    type="button"
                                                                    className="gx-chat-attachment-preview"
                                                                    onClick={() =>
                                                                        handleAttachmentPreview(attachment)
                                                                    }
                                                                    disabled={previewLoading}
                                                                    title={`Preview ${attachment.original_name}`}
                                                                >
                                                                    Preview
                                                                </button>
                                                            )}

                                                            <button
                                                                type="button"
                                                                className="gx-chat-attachment-download"
                                                                onClick={() =>
                                                                    handleAttachmentDownload(attachment)
                                                                }
                                                                title={`Download ${attachment.original_name}`}
                                                            >
                                                                Download
                                                            </button>

                                                        </div>
 
                                                    </div>
                                                ))}
                                            </div>
                                        )}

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

                        {supportIsTyping && (
                            <div className="gx-chat-info" role="status" aria-live="polite">
                                <span aria-hidden="true">● ● ●</span> Support is typing...
                            </div>
                        )}

                        <div ref={bottomRef} />
                    </div>

                    {error && (
                        <div className="gx-chat-error">
                            {error}
                        </div>
                    )}

                    {/* Step 31.6.7.2: Attachment upload progress */}
                    {uploadingAttachment && (
                        <div
                            className="gx-chat-upload-progress"
                            role="status"
                            aria-live="polite"
                        >
                            <div className="gx-chat-upload-header">
                                <span className="gx-chat-upload-filename">
                                    📎 {uploadFileName}
                                </span>

                                <strong>
                                    {uploadProcessing
                                        ? "Processing..."
                                        : `${uploadProgress}%`}
                                </strong>
                            </div>

                            <div
                                className="gx-chat-upload-track"
                                role="progressbar"
                                aria-label="Attachment upload progress"
                                aria-valuemin={0}
                                aria-valuemax={100}
                                aria-valuenow={uploadProgress}
                            >
                                <div
                                    className="gx-chat-upload-fill"
                                    style={{
                                        width: `${uploadProgress}%`,
                                    }}
                                />
                            </div>

                            <div className="gx-chat-upload-status">
                                {uploadProcessing
                                    ? "Upload sent. Waiting for server confirmation..."
                                    : "Uploading attachment..."}
                            </div>
                        </div>
                    )}

                    <form
                        className="gx-chat-footer"
                        onSubmit={handleSend}
                    >
                        {/* Hidden attachment input */}
                        <input
                            ref={fileInputRef}
                            type="file"
                            accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx"
                            onChange={handleAttachmentUpload}
                            style={{ display: "none" }}
                            disabled={uploadingAttachment || sending}
                        />

                        {/* Attachment button */}
                        <button
                            type="button"
                            onClick={() => fileInputRef.current?.click()}
                            disabled={uploadingAttachment || sending}
                            title="Attach file"
                            aria-label="Attach file"
                        >
                            <IconPaperclip size={21} />
                        </button>

                        {/* Existing text input */}
                        <input
                            type="text"
                            value={message}
                            onChange={handleMessageChange}
                            onBlur={stopClientTyping}
                            placeholder={
                                uploadingAttachment
                                    ? "Uploading attachment..."
                                    : "Type your message..."
                            }
                            maxLength={5000}
                            disabled={sending || uploadingAttachment}
                        />

                        {/* Existing send button */}
                        <button
                            type="submit"
                            disabled={!message.trim() || sending || uploadingAttachment}
                            title="Send message"
                        >
                            <IconSend size={21} />
                        </button>
                    </form>
                </section>
            )}

            {/* Step 31.6.7.3: Image and PDF Preview Modal */}
            {(previewFile || previewLoading || previewError) && (
                <div
                    className="gx-chat-preview-overlay"
                    onClick={closeAttachmentPreview}
                >
                    <div
                        className="gx-chat-preview-modal"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Attachment preview"
                        onClick={(event) => event.stopPropagation()}
                    >
                        <div className="gx-chat-preview-header">
                            <strong>
                                {previewFile?.name || "Attachment Preview"}
                            </strong>

                            <button
                                type="button"
                                onClick={closeAttachmentPreview}
                                aria-label="Close preview"
                            >
                                ✕
                            </button>
                        </div>

                        <div className="gx-chat-preview-body">

                            {previewLoading && (
                                <div className="gx-chat-preview-status">
                                    Loading preview...
                                </div>
                            )}

                            {previewError && (
                                <div className="gx-chat-preview-error">
                                    {previewError}
                                </div>
                            )}

                            {previewFile?.type === "image" && (
                                <img
                                    src={previewFile.url}
                                    alt={previewFile.name}
                                    className="gx-chat-preview-image"
                                />
                            )}

                            {previewFile?.type === "pdf" && (
                                <iframe
                                    src={previewFile.url}
                                    title={previewFile.name}
                                    className="gx-chat-preview-pdf"
                                />
                            )}

                        </div>
                    </div>
                </div>
            )}

        </div>
    );
}