import {
    IconWallet,
    IconChartLine,
    IconCoin,
    IconArrowDownCircle,
    IconRefresh,
    IconShoppingCart,
    IconExternalLink,
} from "@tabler/icons-react";

import { useAuth } from "../../context/AuthContext";

import WelcomeCard from "../../components/dashboard/WelcomeCard";
import BalanceCard from "../../components/dashboard/BalanceCard";
import TeamCard from "../../components/dashboard/TeamCard";
import QuickActions from "../../components/dashboard/QuickActions";
import DashboardStatCard from "../../components/dashboard/DashboardStatCard";
import TotalBalanceCard from "../../components/dashboard/TotalBalanceCard";

// Client Banner Slider
import ClientBannerSlider from "../../components/ClientBannerSlider";

import { useDashboard } from "../../context/DashboardContext";

import Loader from "../../components/Loader";
import ClientAnnouncementMarquee from "../../components/ClientAnnouncementMarquee";

export default function Dashboard() {

    const { user } = useAuth();

    const {
        dashboard,
        loading,
        refreshing,
        error,
        loadDashboard
    } = useDashboard();

    if (loading) {
        return <Loader />;
    }

    return (
        <>

            {/* =========================================
                Client Banner Slider
            ========================================= */}

            <div className="dashboard-banner-section mb-3">

                <ClientBannerSlider />

            </div>

            <ClientAnnouncementMarquee />

            {/* =========================================
                Header - Quick Links / Refresh
            ========================================= */}

            <div className="d-flex justify-content-between align-items-center gap-2 mb-3">

                {/* Left - E-Commerce and Forex Live MT5 */}

                <div className="d-flex align-items-center gap-2">

                    {/* E-Commerce */}

                    <a
                        href="https://shop.globexacapital.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        className="btn d-inline-flex align-items-center justify-content-center gap-1"
                        style={{
                            backgroundColor: "#EEF5FC",
                            border: "1px solid #003366",
                            color: "#003366",
                            borderRadius: "8px",
                            padding: "7px 9px",
                            fontSize: "12px",
                            fontWeight: 600,
                        }}
                    >
                        <IconShoppingCart size={17} />

                        <span>E-Commerce</span>

                        <IconExternalLink size={12} />
                    </a>


                    {/* Forex Live MT5 */}

                    <button
                        type="button"
                        className="btn d-inline-flex align-items-center justify-content-center gap-1"
                        style={{
                            backgroundColor: "#F0FDF4",
                            border: "1px solid #15803D",
                            color: "#15803D",
                            borderRadius: "8px",
                            padding: "7px 9px",
                            fontSize: "12px",
                            fontWeight: 600,
                        }}
                        onClick={() =>
                            window.alert("Forex Live MT5 - Coming Soon!")
                        }
                    >
                        <IconChartLine size={17} />

                        <span>Forex Live MT5</span>
                    </button>

                </div>


                {/* Right - Refresh */}

                <button
                    type="button"
                    className="btn btn-outline-primary d-inline-flex align-items-center flex-shrink-0"
                    onClick={() => loadDashboard(true)}
                    disabled={refreshing}
                >
                    <IconRefresh
                        size={18}
                        className={
                            refreshing
                                ? "dashboard-refresh-spin"
                                : ""
                        }
                    />

                    <span className="ms-2 d-none d-sm-inline">
                        {refreshing ? "Refreshing..." : "Refresh"}
                    </span>
                </button>

            </div>


            {/* =========================================
                Error
            ========================================= */}

            {error && (

                <div
                    className="alert alert-danger d-flex align-items-center justify-content-between"
                    role="alert"
                >

                    <div>

                        <strong>Dashboard Error</strong>

                        <div className="small mt-1">
                            {error}
                        </div>

                    </div>

                    <button
                        type="button"
                        className="btn btn-danger btn-sm"
                        onClick={() => loadDashboard()}
                    >
                        Try Again
                    </button>

                </div>

            )}


            {/* =========================================
                Welcome Card
            ========================================= */}

            <WelcomeCard user={user} />


            {/* =========================================
                Balances
            ========================================= */}

            <div className="row mt-3">

                <BalanceCard
                    title="Deposit Balance"
                    value={user?.deposit_balance}
                    icon={IconWallet}
                    color="blue"
                />

                <BalanceCard
                    title="Investment"
                    value={user?.investment_balance}
                    icon={IconChartLine}
                    color="green"
                />

                <BalanceCard
                    title="Income"
                    value={user?.income_balance}
                    icon={IconCoin}
                    color="yellow"
                />

            </div>


            {/* =========================================
                Statistics
            ========================================= */}

            <div className="row g-3 mt-1">

                <DashboardStatCard
                    title="Deposit"
                    today={dashboard?.deposit?.today}
                    lastWeek={dashboard?.deposit?.lastWeek}
                    icon={IconWallet}
                    className="stat-deposit"
                />

                <DashboardStatCard
                    title="Investment"
                    today={dashboard?.investment?.today}
                    lastWeek={dashboard?.investment?.lastWeek}
                    icon={IconChartLine}
                    className="stat-investment"
                />

                <DashboardStatCard
                    title="Income"
                    today={dashboard?.income?.today}
                    lastWeek={dashboard?.income?.lastWeek}
                    icon={IconCoin}
                    className="stat-income"
                />

                <DashboardStatCard
                    title="Withdraw"
                    today={dashboard?.withdraw?.today}
                    lastWeek={dashboard?.withdraw?.lastWeek}
                    icon={IconArrowDownCircle}
                    className="stat-withdraw"
                />

            </div>


            {/* =========================================
                Grand Totals
            ========================================= */}

            <TotalBalanceCard totals={dashboard?.totals} />


            {/* =========================================
                Team
            ========================================= */}

            <div className="mt-3">

                <TeamCard user={user} />

            </div>


            {/* =========================================
                Quick Actions
            ========================================= */}

            <div className="mt-3">

                <QuickActions />

            </div>

        </>
    );
}