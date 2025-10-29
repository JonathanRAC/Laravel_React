import { useEffect, useState } from "react";
import Navbar from "../components/Navbar";
import Footer from "../components/Footer";
import api from "../services/api";
import "../styles/Menu.css";

export default function Menu() {
    const [menu, setMenu] = useState(null);
    const [usuario, setUsuario] = useState(null);
    const [loading, setLoading] = useState(true);

    // 🔹 Cargar usuario solo una vez al montar el componente
    useEffect(() => {
        const storedUser = localStorage.getItem("usuario");
        if (storedUser) {
            setUsuario(JSON.parse(storedUser));
        } else {
            setLoading(false);
        }
    }, []);

    // 🔹 Cargar menú solo cuando haya usuario disponible
    useEffect(() => {
        if (!usuario) return;

        const cargarMenu = async () => {
            try {
                setLoading(true);
                const res = await api.get(`/paciente/menu-hoy/${usuario.id_usuario}`);
                const data = res.data;

                // 🧮 Calcular el día actual correctamente (solo fechas, sin horas)
                if (data.fecha_inicio) {
                    const fechaInicio = new Date(data.fecha_inicio);
                    const hoy = new Date();

                    // Ignorar las horas, solo comparar fechas
                    fechaInicio.setHours(0, 0, 0, 0);
                    hoy.setHours(0, 0, 0, 0);

                    const diffMs = hoy - fechaInicio;
                    const diaActual = Math.floor(diffMs / (1000 * 60 * 60 * 24)) + 1;

                    data.dia_actual = diaActual > 0 ? diaActual : 1; // mínimo día 1
                }

                setMenu(data);
            } catch (err) {
                console.error("❌ Error al cargar menú:", err);
            } finally {
                setLoading(false);
            }
        };

        cargarMenu();
    }, [usuario]);

    // 🔹 Si no hay sesión iniciada
    if (!usuario && !loading) {
        return (
            <p style={{ textAlign: "center", marginTop: "50px" }}>
                ⚠️ Debes iniciar sesión como paciente
            </p>
        );
    }

    return (
        <>
            <Navbar />

            <section className="menu-section">
                <h2>🍽️ Menú del Día</h2>

                {loading ? (
                    <p className="loading">⏳ Cargando menú...</p>
                ) : !menu ? (
                    <p className="no-plan">No tienes un plan asignado o aún no inicia.</p>
                ) : (
                    <div className="menu-info">
                        <p>
                            <strong>Paciente:</strong> {menu.paciente || usuario.nombre}
                        </p>
                        <p>
                            <strong>Plan:</strong> {menu.plan || "Sin plan asignado"}
                        </p>
                        <p>
                            <strong>Día actual:</strong> {menu.dia_actual || "—"}
                        </p>

                        {/* ✅ Mostrar comidas si existen */}
                        {menu.menu && menu.menu.length > 0 ? (
                            <div className="menu-items">
                                {menu.menu.map((m, i) => (
                                    <div key={i} className="menu-card">
                                        <h3>{m.tipo_comida.toUpperCase()}</h3>
                                        <p>
                                            <strong>{m.receta.nombre}</strong> —{" "}
                                            {m.receta.kcal_total} kcal
                                        </p>
                                        <p>{m.receta.descripcion}</p>
                                        <ul>
                                            {m.receta.alimentos.map((a, j) => (
                                                <li key={j}>
                                                    {a.cantidad} {a.unidad} de {a.nombre}
                                                </li>
                                            ))}
                                        </ul>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <p className="no-meals">
                                No hay comidas programadas para hoy.
                            </p>
                        )}
                    </div>
                )}
            </section>

            <Footer />
        </>
    );
}
