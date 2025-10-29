import { useState, useContext } from "react";
import { useNavigate } from "react-router-dom";
import { AuthContext } from "../context/AuthContext";
import { FaUserCircle, FaLock, FaEnvelope } from "react-icons/fa";
import "../styles/Login.css";

export default function Login() {
    const { login } = useContext(AuthContext);
    const navigate = useNavigate();

    const [form, setForm] = useState({ email: "", password: "" });
    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError("");
        setLoading(true);

        try {
            const usuario = await login(form.email, form.password);

            if (!usuario || !usuario.rol) {
                throw new Error("Respuesta inválida del servidor");
            }

            const rol = usuario.rol.toLowerCase();

            // ✅ Redirigir según el rol
            switch (rol) {
                case "paciente":
                    navigate("/paciente");
                    break;
                case "nutricionista":
                    navigate("/nutricionista");
                    break;
                case "repartidor":
                    navigate("/repartidor");
                    break;
                case "admin":
                case "administrador":
                    navigate("/admin");
                    break;
                default:
                    navigate("/");
                    break;
            }
        } catch (err) {
            console.error("Error al iniciar sesión:", err);
            setError("❌ Correo o contraseña incorrectos");
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="login-bg">
            <div className="login-card">
                <div className="login-header">
                    <FaUserCircle className="main-icon" />
                    <h2>Bienvenido a CareCenter</h2>
                    <p>Inicia sesión con tu cuenta</p>
                </div>

                <form onSubmit={handleSubmit}>
                    <div className="input-group">
                        <label>Correo electrónico</label>
                        <div className="input-with-icon">
                            <FaEnvelope className="input-icon" />
                            <input
                                type="email"
                                placeholder="tuemail@carecenter.com"
                                value={form.email}
                                onChange={(e) =>
                                    setForm({ ...form, email: e.target.value })
                                }
                                required
                            />
                        </div>
                    </div>

                    <div className="input-group">
                        <label>Contraseña</label>
                        <div className="input-with-icon">
                            <FaLock className="input-icon" />
                            <input
                                type="password"
                                placeholder="••••••••"
                                value={form.password}
                                onChange={(e) =>
                                    setForm({ ...form, password: e.target.value })
                                }
                                required
                            />
                        </div>
                    </div>

                    {error && <p className="error-text">{error}</p>}

                    <button type="submit" disabled={loading}>
                        {loading ? "Verificando..." : "Iniciar sesión"}
                    </button>
                </form>

                <button
                    type="button"
                    className="register-btn"
                    onClick={() => navigate("/registro")}
                >
                    Registrarse como paciente
                </button>
            </div>
        </div>
    );
}
