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
};

export default chatService;