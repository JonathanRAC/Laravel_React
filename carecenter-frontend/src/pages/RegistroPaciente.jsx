import { useState } from "react";
import { useNavigate } from "react-router-dom";
import { FaUserPlus, FaEnvelope, FaLock, FaUser, FaPhone } from "react-icons/fa";
import "../styles/Login.css";

export default function RegistroPaciente() {
    const navigate = useNavigate();

    const [form, setForm] = useState({
        nombre: "",
        apellido: "",
        email: "",
        password: "",
        telefono: "",
    });

    const [mensaje, setMensaje] = useState("");
    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);

    const handleChange = (e) => {
        setForm({ ...form, [e.target.name]: e.target.value });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError("");
        setMensaje("");
        setLoading(true);

        try {
            const res = await fetch("http://127.0.0.1:8000/api/registro/paciente", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(form),
            });

            if (!res.ok) throw new Error("Error al registrar paciente");

            const data = await res.json();
            setMensaje("✅ Paciente registrado correctamente");

            // Redirigir al login luego de 2 segundos
            setTimeout(() => navigate("/"), 2000);
        } catch (err) {
            console.error(err);
            setError("❌ Error al registrar. Inténtalo nuevamente.");
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="login-bg">
            <div className="login-card">
                <div className="login-header">
                    <FaUserPlus className="main-icon" />
                    <h2>Registro de Paciente</h2>
                    <p>Crea tu cuenta para comenzar</p>
                </div>

                <form onSubmit={handleSubmit}>
                    <div className="input-group">
                        <label>Nombre</label>
                        <div className="input-with-icon">
                            <FaUser className="input-icon" />
                            <input
                                name="nombre"
                                value={form.nombre}
                                onChange={handleChange}
                                placeholder="Tu nombre"
                                required
                            />
                        </div>
                    </div>

                    <div className="input-group">
                        <label>Apellido</label>
                        <div className="input-with-icon">
                            <FaUser className="input-icon" />
                            <input
                                name="apellido"
                                value={form.apellido}
                                onChange={handleChange}
                                placeholder="Tu apellido"
                                required
                            />
                        </div>
                    </div>

                    <div className="input-group">
                        <label>Correo electrónico</label>
                        <div className="input-with-icon">
                            <FaEnvelope className="input-icon" />
                            <input
                                type="email"
                                name="email"
                                value={form.email}
                                onChange={handleChange}
                                placeholder="tuemail@carecenter.com"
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
                                name="password"
                                value={form.password}
                                onChange={handleChange}
                                placeholder="••••••••"
                                required
                            />
                        </div>
                    </div>

                    <div className="input-group">
                        <label>Teléfono</label>
                        <div className="input-with-icon">
                            <FaPhone className="input-icon" />
                            <input
                                name="telefono"
                                value={form.telefono}
                                onChange={handleChange}
                                placeholder="Ej. 65010063"
                                required
                            />
                        </div>
                    </div>

                    {mensaje && <p className="success-text">{mensaje}</p>}
                    {error && <p className="error-text">{error}</p>}

                    <button type="submit" disabled={loading}>
                        {loading ? "Registrando..." : "Registrarse"}
                    </button>

                    <button
                        type="button"
                        className="register-btn"
                        onClick={() => navigate("/")}
                    >
                        Volver al login
                    </button>
                </form>
            </div>
        </div>
    );
}
