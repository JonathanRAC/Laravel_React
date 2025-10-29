import { useEffect, useState } from "react";
import api from "../services/api";
import "../styles/Planes.css"; // ✅ ya apunta a la carpeta styles

export default function Planes() {
    const [planes, setPlanes] = useState([]);

    useEffect(() => {
        api.get("/planes")
            .then((res) => setPlanes(res.data))
            .catch((err) => console.error("Error cargando planes:", err));
    }, []);

    return (
        <div className="planes-container">
            <h1 className="planes-title">Nuestros Planes</h1>
            <div className="planes-grid">
                {planes.map((plan) => (
                    <div key={plan.id_plan} className="plan-card">
                        <h2>{plan.nombre}</h2>
                        <p><strong>Duración:</strong> {plan.tipo_dias} días</p>
                        <p><strong>Objetivo:</strong> {plan.objetivo || "Personalizado"}</p>
                        <p><strong>Calorías diarias:</strong> {plan.kcal_diarias} kcal</p>
                        <button className="btn-plan">Ver Detalles</button>
                    </div>
                ))}
            </div>
        </div>
    );
}
