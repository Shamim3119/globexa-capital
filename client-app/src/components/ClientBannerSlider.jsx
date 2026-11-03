import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";

import {
    IconChevronLeft,
    IconChevronRight,
    IconExternalLink,
} from "@tabler/icons-react";

import api from "../api/api";

import "./ClientBannerSlider.css";

export default function ClientBannerSlider() {

    const navigate = useNavigate();

    const [banners, setBanners] = useState([]);
    const [currentIndex, setCurrentIndex] = useState(0);

    useEffect(() => {

        let mounted = true;

        const fetchBanners = async () => {

            try {

                const response = await api.get("/client-banners");

                if (mounted && response.data?.success) {
                    setBanners(response.data.data || []);
                }

            } catch (error) {
                console.error("Unable to load banners:", error);
            }

        };

        fetchBanners();

        return () => {
            mounted = false;
        };

    }, []);


    useEffect(() => {

        if (banners.length <= 1) {
            return;
        }

        const timer = setInterval(() => {

            setCurrentIndex((prev) =>
                (prev + 1) % banners.length
            );

        }, 5000);

        return () => clearInterval(timer);

    }, [banners.length]);


    const nextSlide = () => {

        setCurrentIndex((prev) =>
            (prev + 1) % banners.length
        );

    };


    const previousSlide = () => {

        setCurrentIndex((prev) =>
            (prev - 1 + banners.length) % banners.length
        );

    };


    const handleBannerClick = (banner) => {

        if (!banner.link || banner.link_type === "none") {
            return;
        }

        if (banner.link_type === "external") {

            try {
                const url = new URL(banner.link);

                if (url.protocol === "https:" || url.protocol === "http:") {
                    window.open(
                        url.href,
                        "_blank",
                        "noopener,noreferrer"
                    );
                }
            } catch {
                console.error("Invalid banner URL");
            }

            return;
        }

        if (banner.link_type === "internal") {

            // Login is required for protected client pages.
            // Save the destination until authentication succeeds.
            sessionStorage.setItem(
                "globexa_banner_redirect",
                banner.link
            );

            navigate("/login");
        }

    };


    if (banners.length === 0) {
        return null;
    }

    const currentBanner = banners[currentIndex];

    return (

        <div className="client-banner-slider">

            <div
                className={`client-banner-slide ${
                    currentBanner.link_type !== "none" && currentBanner.link
                        ? "clickable"
                        : ""
                }`}
                onClick={() => handleBannerClick(currentBanner)}
            >

                <img
                    src={currentBanner.image_url}
                    alt={currentBanner.title}
                    className="client-banner-image"
                />

                <div className="client-banner-overlay">

                    <div className="client-banner-content">

                        <h3>
                            {currentBanner.title}
                        </h3>

                        {currentBanner.description && (
                            <p>
                                {currentBanner.description}
                            </p>
                        )}

                        {currentBanner.link_type !== "none" && currentBanner.link && (
                            <span className="client-banner-link">
                                View Details
                                <IconExternalLink size={16} />
                            </span>
                        )}

                    </div>

                </div>

            </div>


            {banners.length > 1 && (

                <>

                    <button
                        type="button"
                        className="client-banner-prev"
                        onClick={previousSlide}
                        aria-label="Previous banner"
                    >
                        <IconChevronLeft size={20} />
                    </button>

                    <button
                        type="button"
                        className="client-banner-next"
                        onClick={nextSlide}
                        aria-label="Next banner"
                    >
                        <IconChevronRight size={20} />
                    </button>

                    <div className="client-banner-dots">

                        {banners.map((banner, index) => (

                            <button
                                type="button"
                                key={banner.id}
                                className={
                                    index === currentIndex ? "active" : ""
                                }
                                onClick={(event) => {
                                    event.stopPropagation();
                                    setCurrentIndex(index);
                                }}
                                aria-label={`Go to banner ${index + 1}`}
                            />

                        ))}

                    </div>

                </>

            )}

        </div>

    );
}