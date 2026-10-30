import api from "../config/axios";

export const refreshUserBalance = async () => {
  try {
    const storedUser = localStorage.getItem("user");

    if (!storedUser) {
      console.log("User not found in localStorage");
      return null;
    }

    const currentUser = JSON.parse(storedUser);

    const response = await api.get("/get-profile", {
      params: {
        id: currentUser.id,
      },
    });

    // Laravel response: { success: true, user: {...} }
    const profile = response.data?.user;

    if (!response.data?.success || !profile) {
      console.log("Invalid profile response:", response.data);
      return null;
    }

    const updatedUser = {
      ...currentUser,
      ...profile,
    };

    localStorage.setItem("user", JSON.stringify(updatedUser));

    return updatedUser;

  } catch (error) {
    console.error(
      "Balance refresh error:",
      error.response?.data || error.message
    );

    return null;
  }
};