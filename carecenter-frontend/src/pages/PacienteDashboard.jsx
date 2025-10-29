import Navbar from "../components/Navbar";
import Footer from "../components/Footer";

export default function PacienteDashboard() {
    return (
        <>
            <Navbar />
            <section style={{ textAlign: "center", padding: "3rem" }}>
                <h1>Panel del Paciente</h1>
                <p>Aquí podrás ver tus planes, mediciones y entregas.</p>
            </section>
            <Footer />
        </>
    );
}
