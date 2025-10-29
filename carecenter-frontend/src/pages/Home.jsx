import Navbar from "../components/Navbar";
import Footer from "../components/Footer";
import { assets } from "../assets/assets"; // ✅ importamos imágenes
import "../styles/Home.css";

export default function Home() {
    return (
        <>
            <Navbar />

            <section
                className="hero-section"
                style={{ backgroundImage: `url(${assets.hero_food})` }} // ✅ usa tu imagen
            >
                <div className="hero-overlay">
                    <div className="hero-text">
                        <h1>Salud y sabor en cada bocado</h1>
                        <p>
                            Elije nuestros planes, con una deliciosa variedad de platos elaborados por nutricionistas
                            y chefs especializados. ¡Comer saludable nunca fue tan fácil!
                        </p>
                    </div>
                </div>
            </section>

            <Footer />
        </>
    );
}
