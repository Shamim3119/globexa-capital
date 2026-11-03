import { useEffect, useState } from "react";
import api from "../api/api";
import "./ClientAnnouncementMarquee.css";

export default function ClientAnnouncementMarquee() {
    const [announcement, setAnnouncement] = useState("");

    useEffect(() => {
        let mounted = true;

        const loadAnnouncement = async () => {
            try {
                const response = await api.get("/client-announcements");

                const text = response.data?.data?.text;

                if (mounted) {
                    setAnnouncement(
                        typeof text === "string" ? text.trim() : ""
                    );
                }
            } catch (error) {
                console.error("Announcement API Error:", error);
            }
        };

        loadAnnouncement();

        return () => {
            mounted = false;
        };
    }, []);

    // Blank text = no marquee and no empty space
    if (!announcement) {
        return null;
    }

    return (
        <div className="client-announcement-marquee">
            <span className="client-announcement-icon">📢</span>

            <div className="client-announcement-viewport">
                <div
                    className="client-announcement-text"
                    key={announcement}
                >
                    {announcement}
                </div>
            </div>
        </div>
    );
}