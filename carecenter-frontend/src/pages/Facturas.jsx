import { useEffect, useState } from "react";
import Navbar from "../components/Navbar";
import Footer from "../components/Footer";
import api from "../services/api";
import "../styles/Facturas.css";

export default function Facturas() {
    const [facturas, setFacturas] = useState([]);
    const [error, setError] = useState(null);
    const usuario = JSON.parse(localStorage.getItem("usuario"));

    useEffect(() => {
        const cargarFacturas = async () => {
            if (!usuario) {
                setError("⚠️ Debes iniciar sesión como paciente.");
                return;
            }

            try {
                const res = await api.get("/facturas");
                console.log("📦 Facturas desde API:", res.data);

                const idPaciente =
                    usuario?.id_paciente || usuario?.id || usuario?.id_usuario;

                console.log("🧩 ID PACIENTE DETECTADO:", idPaciente);

                const facturasPaciente = res.data.filter(
                    (f) => Number(f.id_paciente) === Number(idPaciente)
                );

                console.log("✅ Facturas filtradas:", facturasPaciente);

                setFacturas(facturasPaciente);
            } catch (err) {
                console.error("❌ Error al cargar facturas:", err);
                setError("No se pudieron cargar las facturas.");
            }
        };

        cargarFacturas();
    }, [usuario]);

    if (error) {
        return (
            <>
                <Navbar />
                <section className="facturas-section">
                    <h2>🧾 Facturas</h2>
                    <p>{error}</p>
                </section>
                <Footer />
            </>
        );
    }

    if (!usuario) {
        return (
            <>
                <Navbar />
                <section className="facturas-section">
                    <p>⚠️ No hay usuario en sesión.</p>
                </section>
                <Footer />
            </>
        );
    }

    return (
        <>
            <Navbar />
            <section className="facturas-section">
                <h2>🧾 Facturas</h2>
                <p>Aquí se muestran tus facturas generadas.</p>

                {facturas.length === 0 ? (
                    <p>No tienes facturas registradas.</p>
                ) : (
                    <div className="tabla-facturas">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Fecha de Emisión</th>
                                    <th>Método de Pago</th>
                                    <th>Total (Bs.)</th>
                                    <th>Estado</th>
                                    <th>Observación</th>
                                </tr>
                            </thead>
                            <tbody>
                                {facturas.map((factura, i) => (
                                    <tr key={factura.id_factura}>
                                        <td>{i + 1}</td>
                                        <td>
                                            {factura.fecha_emision
                                                ? new Date(factura.fecha_emision).toLocaleString("es-BO")
                                                : "Sin fecha"}
                                        </td>
                                        <td>{factura.metodo_pago || "-"}</td>
                                        <td>{factura.total?.toFixed(2) || "0.00"}</td>
                                        <td>{factura.estado || "-"}</td>
                                        <td>{factura.observacion || "-"}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </section>
            <Footer />
        </>
    );
}
