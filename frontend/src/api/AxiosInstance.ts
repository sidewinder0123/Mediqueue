import axios from "axios";

const axiosInstance = axios.create({
  baseURL: "http://localhost:8000/api", // your Laravel API
  headers: {
    "Content-Type": "application/json",
  },
});

// Auto add token if exists
axiosInstance.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");
  if (token) {
    if (!config.headers) {
      config.headers = {};
    }
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default axiosInstance;
