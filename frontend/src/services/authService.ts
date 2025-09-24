import axiosInstance from "../api/AxiosInstance";

export const login = async (email: string, password: string) => {
  const response = await axiosInstance.post("/login", { email, password });
  const data = response.data as { access_token: string };
  localStorage.setItem("token", data.access_token);
  return data;
};

export const logout = async () => {
  await axiosInstance.post("/logout");
  localStorage.removeItem("token");
};

export const getMe = async () => {
  const response = await axiosInstance.get("/me");
  return response.data;
};
