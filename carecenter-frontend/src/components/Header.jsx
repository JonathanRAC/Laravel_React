import { FaUserCircle } from "react-icons/fa";
import "../styles/dashboard.css";

export default function Header() {
    const usuario = JSON.parse(localStorage.getItem("usuario")) || {
        username: "Invitado",
        rol: "Sin rol",
    };

    return (
        <header className="dashboard-header">
            <h1>Bienvenido, {usuario.username}</h1>
            <div className="user-info">
                <FaUserCircle size={28} />
                <span>{usuario.rol}</span>
            </div>
        </header>
    );
}
