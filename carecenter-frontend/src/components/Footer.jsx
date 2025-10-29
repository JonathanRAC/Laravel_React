import React from "react";
import "./../styles/Footer.css";
import { assets } from "../assets/assets";

const Footer = () => {
    return (
        <footer className="footer" id="footer">
            <div className="footer-content">
                <div className="footer-content-left">
                    <img src={assets.logo} alt="logo" />
                    <p>
                        CareCenter es una plataforma dedicada a mejorar la salud y el bienestar a través de la alimentación consciente.
                        Nuestro equipo de nutricionistas especializados diseña planes personalizados y servicios de catering saludables.
                    </p>
                    <div className="footer-social-icons">
                        <img src={assets.facebook_icon} alt="facebook" />
                        <img src={assets.twitter_icon} alt="twitter" />
                        <img src={assets.linkedin_icon} alt="linkedin" />
                    </div>
                </div>

                <div className="footer-content-center">
                    <h2>CareCenter SC</h2>
                    <ul>
                        <li>Inicio</li>
                        <li>Sobre Nosotros</li>
                        <li>Delivery</li>
                        <li>Política y privacidad</li>
                    </ul>
                </div>

                <div className="footer-content-right">
                    <h2>Ponte en contacto</h2>
                    <ul>
                        <li>713-22-441</li>
                        <li>carecenter-sc@hotmail.com</li>
                    </ul>
                </div>
            </div>

            <hr />

            <p className="footer-copyright">
                <img src={assets.jausi_icon} alt="logo" className="footer-logo" />
                Copyright 2025 © Los Jausis 2.0 - Todos los derechos reservados
            </p>
        </footer>
    );
};

export default Footer;
