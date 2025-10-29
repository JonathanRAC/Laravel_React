import React from "react";
import { Link, useLocation, useNavigate } from "react-router-dom";
import { assets } from "../assets/assets";
import { useAuth } from "../context/AuthContext";
import "../styles/Navbar.css";

export default function Navbar() {
    const location = useLocation();
    const navigate = useNavigate();
    const { usuario, logout } = useAuth(); // 🔹 obtenemos datos del contexto

    const handleLogout = () => {
        logout();
        navigate("/"); // volver al inicio después de cerrar sesión
    };

    return (
        <nav className="navbar">
            <div className="navbar-container">
                {/* 🔹 Logo */}
                <div className="navbar-logo">
                    <img src={assets.logo} alt="CareCenter" />
                </div>

                {/* 🔹 Enlaces */}
                <ul className="navbar-links">
                    <li className={location.pathname === "/" ? "active" : ""}>
                        <Link to="/">Inicio</Link>
                    </li>
                    <li className={location.pathname === "/menu" ? "active" : ""}>
                        <Link to="/menu">Menú</Link>
                    </li>
                    <li className={location.pathname === "/recetas" ? "active" : ""}>
                        <Link to="/recetas">Recetas</Link>
                    </li>
                    {/* <li className={location.pathname === "/facturas" ? "active" : ""}>
                        <Link to="/facturas">Facturas</Link>
                    </li> */}
                </ul>

                {/* 🔹 Botón login o perfil */}
                <div className="navbar-login">
                    {usuario ? (
                        <div className="user-info">
                            <span className="username">
                                {usuario.nombre || usuario.email}
                            </span>
                            <button onClick={handleLogout} className="btn-login logout">
                                Cerrar sesión
                            </button>
                        </div>
                    ) : (
                        <Link to="/login" className="btn-login">
                            Iniciar Sesión
                        </Link>
                    )}
                </div>
            </div>
        </nav>
    );
}
