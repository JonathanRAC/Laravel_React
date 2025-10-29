import Navbar from "../components/Navbar";
import Footer from "../components/Footer";

export default function AdminDashboard() {
    return (
        <>
            <Navbar />
            <section style={{ textAlign: "center", padding: "3rem" }}>
                <h1>Panel del Administrador</h1>
                <p>Gestión general de usuarios, planes y reportes.</p>
            </section>
            <Footer />
        </>
    );
}
