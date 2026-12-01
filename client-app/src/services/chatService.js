import api from "../api/api";

const chatService = {
    getConversation: async () => {
        const response = await api.get("/chat/conversation");
        return response.data;
    },

    getMessages: async (beforeId = null) => {
        const response = await api.get("/chat/messages", {
            params: beforeId ? { before_id: beforeId } : {},
        });

        return response.data;
    },

    sendMessage: async (message) => {
        const response = await api.post("/chat/messages", {
            message,
        });

        return response.data;
    },

    getUnreadCount: async () => {
        const response = await api.get("/chat/unread-count");
        return response.data;
    },

    getAdminPresence: async () => {
        const response = await api.get("/chat/admin-presence");
        return response.data;
    },

    markAsRead: async () => {
        const response = await api.post("/chat/read");
        return response.data;
    },

    // Step 30: Update Client Typing Status
    updateTyping: async (typing) => {
        const response = await api.post("/chat/typing", {
            typing: Boolean(typing),
        });

        return response.data;
    },

    getTypingStatus: async () => {
        const response = await api.get("/chat/typing");
        return response.data;
    },

  
    // Step 31.6.7.1: Upload attachment with progress tracking
    uploadAttachment: async (file, onProgress = null) => {
        const formData = new FormData();

        formData.append("file", file);

        const response = await api.post(
            "/chat/attachments",
            formData,
            {
                onUploadProgress: (progressEvent) => {
                    if (
                        typeof onProgress === "function" &&
                        progressEvent.total
                    ) {
                        const percent = Math.min(
                            100,
                            Math.round(
                                (progressEvent.loaded * 100) /
                                progressEvent.total
                            )
                        );

                        onProgress(percent);
                    }
                },
            }
        );

        return response.data;
    },

    // Step 31: Secure attachment download
    downloadAttachment: async (attachmentId) => {
        const response = await api.get(
            `/chat/attachments/${attachmentId}/download`,
            {
                responseType: "blob",
            }
        );

        return response.data;
    },
};

export default chatService;