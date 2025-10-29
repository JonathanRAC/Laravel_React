import LayoutDashboard from "../components/LayoutDashboard";
import { FaUtensils, FaHeartbeat, FaTruck, FaUser } from "react-icons/fa";

export default function DashboardPaciente() {
    const menuItems = [
        { label: "Mis Planes", icon: <FaUtensils />, path: "/paciente/planes" },
        { label: "Mis Mediciones", icon: <FaHeartbeat />, path: "/paciente/mediciones" },
        { label: "Mis Entregas", icon: <FaTruck />, path: "/paciente/entregas" },
        { label: "Perfil", icon: <FaUser />, path: "/paciente/perfil" },
    ];

    return (
        <LayoutDashboard menuItems={menuItems}>
            <h2>Panel del Paciente</h2>
            <p>Bienvenido a tu área personal. Aquí podrás ver tus planes, progreso y entregas.</p>
        </LayoutDashboard>
    );
}
