import { useEffect, useState } from "react";
import api from "../services/api";
import Navbar from "../components/Navbar";
import Footer from "../components/Footer";
import "../styles/Recetas.css";

export default function Recetas() {
    const [recetas, setRecetas] = useState([]);
    const [expanded, setExpanded] = useState(null);

    useEffect(() => {
        const cargarRecetas = async () => {
            try {
                const res = await api.get("/recetas");
                setRecetas(res.data);
            } catch (err) {
                console.error("Error al cargar recetas:", err);
            }
        };
        cargarRecetas();
    }, []);

    return (
        <>
            <Navbar />
            <section className="recetas-section">
                <h2>🥗 Recetas Saludables</h2>
                <p>
                    Aprende a preparar comidas fáciles y nutritivas con ingredientes naturales.
                </p>

                <div className="recetas-grid">
                    {recetas.map((receta, index) => (
                        <div key={index} className="receta-card">
                            <h3>{receta.nombre}</h3>
                            <p>{receta.descripcion}</p>

                            <p className="kcal">
                                🔥 <strong>{receta.kcal_total} kcal</strong>
                            </p>

                            <button
                                className="ver-btn"
                                onClick={() => setExpanded(expanded === index ? null : index)}
                            >
                                {expanded === index ? "▲ Ocultar ingredientes" : "▼ Ver ingredientes"}
                            </button>

                            {expanded === index && (
                                <ul className="ingredientes-list">
                                    {receta.alimentos?.map((a, i) => (
                                        <li key={i}>
                                            {a.pivot.cantidad} {a.pivot.unidad} de {a.nombre}
                                        </li>
                                    ))}
                                </ul>
                            )}
                        </div>
                    ))}
                </div>
            </section>
            <Footer />
        </>
    );
}
