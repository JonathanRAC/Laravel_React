import Navbar from "../components/Navbar";
import Footer from "../components/Footer";

export default function RepartidorDashboard() {
    return (
        <>
            <Navbar />
            <section style={{ textAlign: "center", padding: "3rem" }}>
                <h1>Panel del Repartidor</h1>
                <p>Aquí podrás ver tus entregas programadas y su estado.</p>
            </section>
            <Footer />
        </>
    );
}
