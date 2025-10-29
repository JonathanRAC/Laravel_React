import { BrowserRouter, Routes, Route, Navigate } from "react-router-dom";
import { AuthProvider, useAuth } from "./context/AuthContext";

// 🏠 Páginas principales
import Home from "./pages/Home";
import Menu from "./pages/Menu";
import Recetas from "./pages/Recetas";
import Facturas from "./pages/Facturas";
import Login from "./pages/Login";
import RegistroPaciente from "./pages/RegistroPaciente";

// 🧠 Dashboards por rol
import NutricionistaDashboard from "./pages/NutricionistaDashboard";
import PacienteDashboard from "./pages/PacienteDashboard";
import RepartidorDashboard from "./pages/RepartidorDashboard";
import AdminDashboard from "./pages/AdminDashboard";

// ❌ Página no encontrada
function NotFound() {
  return (
    <div style={{ textAlign: "center", marginTop: "10rem" }}>
      <h1>404 - Página no encontrada</h1>
      <p>Lo sentimos, el recurso solicitado no existe.</p>
    </div>
  );
}

// 🔒 Componente para proteger rutas por rol
function PrivateRoute({ children, roles }) {
  const { usuario } = useAuth();

  if (!usuario) return <Navigate to="/login" replace />;
  if (roles && !roles.includes(usuario.rol.toLowerCase()))
    return <Navigate to="/" replace />;

  return children;
}

// 🌐 APP PRINCIPAL
export default function App() {
  return (
    <BrowserRouter>
      {/* ✅ Envuelve todas las rutas dentro del AuthProvider */}
      <AuthProvider>
        <Routes>
          {/* 🌍 Páginas públicas */}
          <Route path="/" element={<Home />} />
          <Route path="/menu" element={<Menu />} />
          <Route path="/recetas" element={<Recetas />} />
          <Route path="/facturas" element={<Facturas />} />
          <Route path="/login" element={<Login />} />
          <Route path="/registro" element={<RegistroPaciente />} />

          {/* 👩‍⚕️ Rutas protegidas por rol */}
          <Route
            path="/nutricionista"
            element={
              <PrivateRoute roles={["nutricionista"]}>
                <NutricionistaDashboard />
              </PrivateRoute>
            }
          />

          <Route
            path="/paciente"
            element={
              <PrivateRoute roles={["paciente"]}>
                <PacienteDashboard />
              </PrivateRoute>
            }
          />

          <Route
            path="/repartidor"
            element={
              <PrivateRoute roles={["repartidor"]}>
                <RepartidorDashboard />
              </PrivateRoute>
            }
          />

          <Route
            path="/admin"
            element={
              <PrivateRoute roles={["admin", "administrador"]}>
                <AdminDashboard />
              </PrivateRoute>
            }
          />

          {/* ❌ Página 404 */}
          <Route path="*" element={<NotFound />} />
        </Routes>
      </AuthProvider>
    </BrowserRouter>
  );
}
