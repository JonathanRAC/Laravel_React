import { useEffect, useState } from "react";
import api from "../services/api";
import "../styles/NutricionistaDashboard.css";

export default function NutricionistaDashboard() {
    const [pacientes, setPacientes] = useState([]);
    const [planes, setPlanes] = useState([]);
    const [form, setForm] = useState({
        id_paciente: "",
        id_plan: "",
        fecha_inicio: "",
        fecha_fin: "",
    });
    const [mensaje, setMensaje] = useState("");

    // Cargar pacientes y planes
    useEffect(() => {
        const fetchData = async () => {
            try {
                const p1 = await api.get("/pacientes");
                const p2 = await api.get("/planes");
                setPacientes(p1.data);
                setPlanes(p2.data);
            } catch (err) {
                console.error("Error al cargar datos:", err);
            }
        };
        fetchData();
    }, []);

    const asignarPlan = async (e) => {
        e.preventDefault();
        setMensaje("");
        try {
            const res = await api.post("/nutricionista/asignar-plan", form);
            setMensaje("✅ " + res.data.message);
        } catch (err) {
            console.error(err);
            setMensaje("❌ Error al asignar plan");
        }
    };

    return (
        <div className="nutri-container">
            <div className="nutri-card">
                <h2>🧾 Asignar Plan a Paciente</h2>

                <form className="asignar-form" onSubmit={asignarPlan}>
                    <label>Seleccionar Paciente:</label>
                    <select
                        value={form.id_paciente}
                        onChange={(e) => setForm({ ...form, id_paciente: e.target.value })}
                        required
                    >
                        <option value="">-- Seleccionar --</option>
                        {pacientes.map((p) => (
                            <option key={p.id_paciente} value={p.id_paciente}>
                                {p.nombre} {p.apellido}
                            </option>
                        ))}
                    </select>

                    <label>Seleccionar Plan:</label>
                    <select
                        value={form.id_plan}
                        onChange={(e) => setForm({ ...form, id_plan: e.target.value })}
                        required
                    >
                        <option value="">-- Seleccionar --</option>
                        {planes.map((p) => (
                            <option key={p.id_plan} value={p.id_plan}>
                                {p.nombre} ({p.tipo_dias} días)
                            </option>
                        ))}
                    </select>

                    <label>Fecha inicio:</label>
                    <input
                        type="date"
                        value={form.fecha_inicio}
                        onChange={(e) => setForm({ ...form, fecha_inicio: e.target.value })}
                        required
                    />

                    <label>Fecha fin:</label>
                    <input
                        type="date"
                        value={form.fecha_fin}
                        onChange={(e) => setForm({ ...form, fecha_fin: e.target.value })}
                        required
                    />

                    <button type="submit">Asignar Plan</button>
                </form>

                {mensaje && <p className="msg">{mensaje}</p>}
            </div>
        </div>
    );
}
