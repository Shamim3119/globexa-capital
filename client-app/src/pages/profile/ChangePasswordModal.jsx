import { useState } from "react";

import {
    IconLock,
    IconEye,
    IconEyeOff,
    IconDeviceFloppy,
} from "@tabler/icons-react";

export default function ChangePasswordModal({
    open,
    onClose,
    onSubmit,
    saving = false,
}) {

    const [form, setForm] = useState({
        current_password: "",
        password: "",
        password_confirmation: "",
    });

    const [showPassword, setShowPassword] = useState({
        current_password: false,
        password: false,
        password_confirmation: false,
    });

    if (!open) {
        return null;
    }

    const handleChange = (field, value) => {

        setForm((previous) => ({
            ...previous,
            [field]: value,
        }));

    };

    const togglePassword = (field) => {

        setShowPassword((previous) => ({
            ...previous,
            [field]: !previous[field],
        }));

    };

    const resetForm = () => {

        setForm({
            current_password: "",
            password: "",
            password_confirmation: "",
        });

        setShowPassword({
            current_password: false,
            password: false,
            password_confirmation: false,
        });

    };

    const handleClose = () => {

        if (saving) {
            return;
        }

        resetForm();
        onClose();

    };

    const handleSubmit = async (e) => {

        e.preventDefault();

        if (!form.current_password) {
            return;
        }

        if (form.password.length < 8) {
            return;
        }

        if (form.password !== form.password_confirmation) {
            return;
        }

        if (form.current_password === form.password) {
            return;
        }

        await onSubmit(form);

    };

    const renderPasswordField = (
        label,
        field,
        placeholder
    ) => {

        const visible = showPassword[field];

        return (

            <div className="mb-3">

                <label
                    className="form-label"
                    htmlFor={field}
                >
                    {label}
                </label>

                <div className="input-group">

                    <input
                        id={field}
                        type={visible ? "text" : "password"}
                        className="form-control"
                        placeholder={placeholder}
                        value={form[field]}
                        onChange={(e) =>
                            handleChange(
                                field,
                                e.target.value
                            )
                        }
                        autoComplete={
                            field === "current_password"
                                ? "current-password"
                                : "new-password"
                        }
                        disabled={saving}
                        required
                    />

                    <button
                        type="button"
                        className="btn btn-outline-secondary"
                        onClick={() =>
                            togglePassword(field)
                        }
                        disabled={saving}
                        aria-label={
                            visible
                                ? `Hide ${label}`
                                : `Show ${label}`
                        }
                    >

                        {visible ? (

                            <IconEyeOff size={20} />

                        ) : (

                            <IconEye size={20} />

                        )}

                    </button>

                </div>

            </div>

        );

    };

    const passwordMismatch =
        form.password_confirmation.length > 0 &&
        form.password !== form.password_confirmation;

    const passwordTooShort =
        form.password.length > 0 &&
        form.password.length < 8;

    const samePassword =
        form.current_password.length > 0 &&
        form.password.length > 0 &&
        form.current_password === form.password;

    return (

        <div
            className="modal modal-blur fade show d-block"
            tabIndex="-1"
            role="dialog"
            aria-modal="true"
            aria-labelledby="change-password-title"
            style={{
                backgroundColor: "rgba(0, 0, 0, 0.5)",
                zIndex: 1055,
            }}
        >

            <div
                className="modal-dialog modal-dialog-centered"
                role="document"
            >

                <div className="modal-content">

                    {/* Header */}

                    <div className="modal-header">

                        <h5
                            className="modal-title"
                            id="change-password-title"
                        >

                            <IconLock
                                size={20}
                                className="me-2 text-primary"
                            />

                            Change Password

                        </h5>

                        <button
                            type="button"
                            className="btn-close"
                            onClick={handleClose}
                            disabled={saving}
                            aria-label="Close"
                        />

                    </div>

                    {/* Form */}

                    <form onSubmit={handleSubmit}>

                        <div className="modal-body">

                            <div className="alert alert-info mb-4">

                                Enter your existing password
                                and choose a new password.

                            </div>

                            {renderPasswordField(
                                "Existing Password",
                                "current_password",
                                "Enter existing password"
                            )}

                            {renderPasswordField(
                                "New Password",
                                "password",
                                "Enter new password"
                            )}

                            {passwordTooShort && (

                                <div className="text-danger small mb-3">

                                    Password must be at least
                                    8 characters.

                                </div>

                            )}

                            {samePassword && (

                                <div className="text-danger small mb-3">

                                    New password must be different
                                    from existing password.

                                </div>

                            )}

                            {renderPasswordField(
                                "Confirm New Password",
                                "password_confirmation",
                                "Confirm new password"
                            )}

                            {passwordMismatch && (

                                <div className="text-danger small mb-3">

                                    Password confirmation
                                    does not match.

                                </div>

                            )}

                            <div className="form-hint">

                                After changing your password,
                                you will be logged out and
                                must sign in again.

                            </div>

                        </div>

                        {/* Footer */}

                        <div className="modal-footer">

                            <button
                                type="button"
                                className="btn btn-link"
                                onClick={handleClose}
                                disabled={saving}
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                className="btn btn-primary"
                                disabled={
                                    saving ||
                                    !form.current_password ||
                                    form.password.length < 8 ||
                                    !form.password_confirmation ||
                                    passwordMismatch ||
                                    samePassword
                                }
                            >

                                {saving ? (

                                    <>
                                        <span
                                            className="spinner-border spinner-border-sm me-2"
                                        />

                                        Changing...
                                    </>

                                ) : (

                                    <>
                                        <IconDeviceFloppy
                                            size={18}
                                            className="me-2"
                                        />

                                        Change Password
                                    </>

                                )}

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    );

}