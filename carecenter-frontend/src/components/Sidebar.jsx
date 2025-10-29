import { FaUser, FaUtensils, FaChartBar, FaSignOutAlt } from "react-icons/fa";
import { useNavigate } from "react-router-dom";
import "../styles/dashboard.css";

export default function Sidebar({ menuItems = [] }) {
    const navigate = useNavigate();

    return (
        <aside className="sidebar">
            <h2 className="sidebar-logo">🍽️ CareCenter</h2>
            <ul className="sidebar-menu">
                {menuItems.map((item) => (
                    <li key={item.label} onClick={() => navigate(item.path)}>
                        {item.icon} <span>{item.label}</span>
                    </li>
                ))}
            </ul>
            <button
                className="logout-btn"
                onClick={() => {
                    localStorage.clear();
                    navigate("/");
                }}
            >
                <FaSignOutAlt /> Cerrar sesión
            </button>
        </aside>
    );
}
