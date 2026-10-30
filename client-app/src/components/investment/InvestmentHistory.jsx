import { useState } from "react";

import {
    IconChartLine,
    IconCalendar,
    IconCash,
    IconPercentage,
    IconArrowUp,
    IconX,
    IconCheck,
} from "@tabler/icons-react";

import { useInvestment } from "../../context/InvestmentContext";
import { useToast } from "../../context/ToastContext";

export default function InvestmentHistory() {

    const { showToast } = useToast();

    const {
        investments,
        investmentsLoading,
        planName,
        plans,
        upgradeInvestment,
    } = useInvestment();

    /*
    |--------------------------------------------------------------------------
    | Upgrade Modal State
    |--------------------------------------------------------------------------
    */

    const [selectedInvestment, setSelectedInvestment] = useState(null);
    const [upgradePlan, setUpgradePlan] = useState("");
    const [upgrading, setUpgrading] = useState(false);

    /*
    |--------------------------------------------------------------------------
    | Format Date
    |--------------------------------------------------------------------------
    */

    const formatDate = (dateString) => {

        if (!dateString) {
            return "-";
        }

        const date = new Date(dateString);

        if (isNaN(date.getTime())) {
            return "-";
        }

        return date.toLocaleString("en-GB", {
            day: "2-digit",
            month: "short",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit",
            hour12: true,
        });

    };

    /*
    |--------------------------------------------------------------------------
    | Get Investment Plan
    |--------------------------------------------------------------------------
    */

    const getPlan = (planId) => {

        return plans.find(
            (plan) =>
                Number(plan.id) === Number(planId)
        );

    };

    /*
    |--------------------------------------------------------------------------
    | Calculate Investment Duration
    |--------------------------------------------------------------------------
    */

    const getDuration = (item) => {

        const plan = getPlan(item.investment_id);

        const packageStartDate =
            item.package_started_at ||
            item.start_date ||
            item.created_at;

        const startDate = new Date(packageStartDate);

        const today = new Date();

        const diffTime =
            today.getTime() - startDate.getTime();

        const daysPassed = Number.isNaN(diffTime)
            ? 0
            : Math.max(
                0,
                Math.floor(
                    diffTime / (1000 * 60 * 60 * 24)
                )
            );

        const totalDays = Number(plan?.day || 0);

        const daysLeft = Math.max(
            0,
            totalDays - daysPassed
        );

        return {
            packageStartDate,
            daysPassed,
            daysLeft,
        };

    };

    /*
    |--------------------------------------------------------------------------
    | Available Upgrade Plans
    |--------------------------------------------------------------------------
    */

    const upgradePlans = selectedInvestment
        ? plans.filter(
            (plan) =>
                Number(plan.id) >
                Number(selectedInvestment.investment_id)
        )
        : [];

    /*
    |--------------------------------------------------------------------------
    | Open Upgrade Modal
    |--------------------------------------------------------------------------
    */

    const openUpgrade = (item) => {

        setSelectedInvestment(item);
        setUpgradePlan("");

    };

    /*
    |--------------------------------------------------------------------------
    | Close Upgrade Modal
    |--------------------------------------------------------------------------
    */

    const closeUpgrade = () => {

        if (upgrading) {
            return;
        }

        setSelectedInvestment(null);
        setUpgradePlan("");

    };

    /*
    |--------------------------------------------------------------------------
    | Submit Upgrade
    |--------------------------------------------------------------------------
    */

    const handleUpgrade = async () => {

        if (!selectedInvestment) {
            return;
        }

        if (!upgradePlan) {

            showToast(
                "Please select an investment package.",
                "danger"
            );

            return;
        }

        try {

            setUpgrading(true);

            const result = await upgradeInvestment(
                selectedInvestment.id,
                Number(upgradePlan)
            );

            if (result?.success) {

                showToast(
                    result.message ||
                    "Investment upgraded successfully.",
                    "success"
                );

                setSelectedInvestment(null);
                setUpgradePlan("");

            } else {

                showToast(
                    result?.message ||
                    "Investment upgrade failed.",
                    "danger"
                );

            }

        } finally {

            setUpgrading(false);

        }

    };

    /*
    |--------------------------------------------------------------------------
    | Loading
    |--------------------------------------------------------------------------
    */

    if (investmentsLoading) {

        return (

            <div className="card">

                <div className="card-body text-center py-5">

                    <div
                        className="spinner-border text-primary"
                        role="status"
                    />

                    <div className="text-secondary mt-3">
                        Loading investment history...
                    </div>

                </div>

            </div>

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Empty History
    |--------------------------------------------------------------------------
    */

    if (!investments.length) {

        return (

            <div className="card">

                <div className="card-body text-center py-5">

                    <IconChartLine
                        size={48}
                        className="text-secondary mb-3"
                    />

                    <h3>No Investments Found</h3>

                    <div className="text-secondary">
                        You have not created any investment yet.
                    </div>

                </div>

            </div>

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Investment History
    |--------------------------------------------------------------------------
    */

    return (

        <>

            <div className="card">

                <div className="card-header">

                    <div>

                        <h3 className="card-title mb-1">
                            Investment History
                        </h3>

                        <div className="text-secondary">
                            Your investment transactions
                        </div>

                    </div>

                </div>

                <div className="list-group list-group-flush">

                    {investments.map((item) => {

                        const {
                            packageStartDate,
                            daysPassed,
                            daysLeft,
                        } = getDuration(item);

                        const availablePlans = plans.filter(
                            (plan) =>
                                Number(plan.id) >
                                Number(item.investment_id)
                        );

                        const isActive =
                            Number(item.inactive) === 0;

                        return (

                            <div
                                key={item.id}
                                className="list-group-item"
                            >

                                <div className="row align-items-center g-3">

                                    {/* Icon */}

                                    <div className="col-auto">

                                        <span className="avatar bg-primary-lt">

                                            <IconChartLine size={22} />

                                        </span>

                                    </div>

                                    {/* Investment Information */}

                                    <div className="col">

                                        <div className="fw-bold">

                                            Investment #{item.id}

                                        </div>

                                        <div className="text-secondary small">

                                            {planName(item.investment_id)}

                                        </div>

                                        {/* Package Start Date */}

                                        <div className="text-secondary small mt-1">

                                            <IconCalendar
                                                size={15}
                                                className="me-1"
                                            />

                                            Started: {formatDate(packageStartDate)}

                                        </div>

                                        {/* Days Passed */}

                                        <div className="text-secondary small mt-1">

                                            Days Passed: {daysPassed}

                                        </div>

                                        {/* Days Left */}

                                        <div className="text-secondary small mt-1">

                                            Days Left: {daysLeft}

                                        </div>

                                        {/* Status */}

                                        <div className="mt-2">

                                            {isActive ? (

                                                <span className="badge bg-success-lt text-success">
                                                    Active
                                                </span>

                                            ) : (

                                                <span className="badge bg-danger-lt text-danger">
                                                    Inactive
                                                </span>

                                            )}

                                        </div>

                                    </div>

                                    {/* Amount and Actions */}

                                    <div className="col-12 col-md-auto text-md-end">

                                        <div className="fw-bold">

                                            <IconCash
                                                size={16}
                                                className="me-1"
                                            />

                                            $ {Number(item.amount || 0).toFixed(2)}

                                        </div>

                                        {/* Total Income */}

                                        <div className="text-success small mt-1">

                                            Total Income:
                                            {" "}
                                            $ {Number(item.total_income || 0).toFixed(2)}

                                        </div>

                                        {/* Commission */}

                                        {item.commission !== undefined && (

                                            <div className="text-success small mt-1">

                                                <IconPercentage
                                                    size={14}
                                                    className="me-1"
                                                />

                                                Commission:
                                                {" "}
                                                {item.commission}

                                            </div>

                                        )}

                                        {/* Upgrade Button */}

                                        {isActive && availablePlans.length > 0 && (

                                            <button
                                                type="button"
                                                className="btn btn-primary btn-sm mt-3"
                                                onClick={() => openUpgrade(item)}
                                            >

                                                <IconArrowUp
                                                    size={16}
                                                    className="me-1"
                                                />

                                                Upgrade

                                            </button>

                                        )}

                                    </div>

                                </div>

                            </div>

                        );

                    })}

                </div>

            </div>

            {/* =========================================================
                Upgrade Modal
            ========================================================= */}

            {selectedInvestment && (

                <div
                    className="modal show d-block"
                    tabIndex="-1"
                    role="dialog"
                    aria-modal="true"
                    style={{
                        backgroundColor: "rgba(0,0,0,0.5)",
                    }}
                >

                    <div className="modal-dialog modal-dialog-centered">

                        <div className="modal-content">

                            {/* Modal Header */}

                            <div className="modal-header">

                                <h5 className="modal-title">

                                    <IconArrowUp
                                        size={20}
                                        className="me-2 text-primary"
                                    />

                                    Upgrade Investment

                                </h5>

                                <button
                                    type="button"
                                    className="btn-close"
                                    onClick={closeUpgrade}
                                    disabled={upgrading}
                                    aria-label="Close"
                                />

                            </div>

                            {/* Modal Body */}

                            <div className="modal-body">

                                {/* Current Investment */}

                                <div className="alert alert-primary">

                                    <div className="fw-bold mb-2">
                                        Current Investment
                                    </div>

                                    <div className="d-flex justify-content-between">

                                        <span>
                                            Investment ID
                                        </span>

                                        <strong>
                                            #{selectedInvestment.id}
                                        </strong>

                                    </div>

                                    <div className="d-flex justify-content-between mt-2">

                                        <span>
                                            Current Package
                                        </span>

                                        <strong>
                                            {planName(
                                                selectedInvestment.investment_id
                                            )}
                                        </strong>

                                    </div>

                                    <div className="d-flex justify-content-between mt-2">

                                        <span>
                                            Investment Amount
                                        </span>

                                        <strong>
                                            $ {Number(
                                                selectedInvestment.amount || 0
                                            ).toFixed(2)}
                                        </strong>

                                    </div>

                                </div>

                                {/* Select Upgrade Package */}

                                <label className="form-label fw-bold">

                                    Select New Investment Package

                                </label>

                                {upgradePlans.length > 0 ? (

                                    <div className="list-group">

                                        {upgradePlans.map((plan) => (

                                            <label
                                                key={plan.id}
                                                className="list-group-item"
                                                style={{
                                                    cursor: "pointer",
                                                }}
                                            >

                                                <div className="d-flex align-items-center">

                                                    <input
                                                        type="radio"
                                                        className="form-check-input me-3"
                                                        name="upgradePlan"
                                                        value={plan.id}
                                                        checked={
                                                            upgradePlan ===
                                                            String(plan.id)
                                                        }
                                                        onChange={() =>
                                                            setUpgradePlan(
                                                                String(plan.id)
                                                            )
                                                        }
                                                        disabled={upgrading}
                                                    />

                                                    <div>

                                                        <div className="fw-bold">

                                                            {plan.day} Days

                                                        </div>

                                                        <div className="text-secondary small">

                                                            Commission:
                                                            {" "}
                                                            {plan.deposite_commission}%

                                                        </div>

                                                    </div>

                                                </div>

                                            </label>

                                        ))}

                                    </div>

                                ) : (

                                    <div className="alert alert-warning mb-0">

                                        No higher investment packages available.

                                    </div>

                                )}

                                <div className="text-secondary small mt-3">

                                    Upgrading will restart the package duration
                                    and the two-day waiting period for daily income.

                                </div>

                            </div>

                            {/* Modal Footer */}

                            <div className="modal-footer">

                                <button
                                    type="button"
                                    className="btn btn-secondary"
                                    onClick={closeUpgrade}
                                    disabled={upgrading}
                                >

                                    <IconX
                                        size={16}
                                        className="me-1"
                                    />

                                    Cancel

                                </button>

                                <button
                                    type="button"
                                    className="btn btn-primary"
                                    onClick={handleUpgrade}
                                    disabled={
                                        upgrading ||
                                        !upgradePlan ||
                                        upgradePlans.length === 0
                                    }
                                >

                                    {upgrading ? (

                                        <>
                                            <span
                                                className="spinner-border spinner-border-sm me-2"
                                                role="status"
                                            />

                                            Upgrading...
                                        </>

                                    ) : (

                                        <>

                                            <IconCheck
                                                size={16}
                                                className="me-1"
                                            />

                                            Confirm Upgrade

                                        </>

                                    )}

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            )}

        </>

    );

}