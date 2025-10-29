import { createContext, useState, useContext } from "react";
import api from "../services/api";

export const AuthContext = createContext();

export const AuthProvider = ({ children }) => {
    const [usuario, setUsuario] = useState(
        JSON.parse(localStorage.getItem("usuario")) || null
    );

    // 🧠 Login con API Laravel
    const login = async (email, password) => {
        try {
            const res = await api.post("/login", { email, password });

            // Laravel debería responder algo como:
            // { message: "ok", usuario: { id_usuario, rol, ... }, token: "..." }

            const userData = res.data.usuario || res.data.user || res.data;

            if (!userData) throw new Error("Respuesta inválida del servidor");

            setUsuario(userData);
            localStorage.setItem("usuario", JSON.stringify(userData));

            // (Opcional: guarda token si existe)
            if (res.data.token) localStorage.setItem("token", res.data.token);

            return userData;
        } catch (err) {
            console.error("Error de login:", err.response?.data || err.message);
            throw new Error("Correo o contraseña incorrectos");
        }
    };

    // 🚪 Cerrar sesión
    const logout = () => {
        setUsuario(null);
        localStorage.removeItem("usuario");
        localStorage.removeItem("token");
    };

    return (
        <AuthContext.Provider value={{ usuario, login, logout }}>
            {children}
        </AuthContext.Provider>
    );
};

// Hook personalizado
export const useAuth = () => useContext(AuthContext);
