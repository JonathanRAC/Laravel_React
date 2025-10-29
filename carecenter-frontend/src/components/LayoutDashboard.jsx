import Sidebar from "./Sidebar";
import Header from "./Header";
import "../styles/dashboard.css";

export default function LayoutDashboard({ children, menuItems }) {
    return (
        <div className="dashboard-container">
            <Sidebar menuItems={menuItems} />
            <div className="dashboard-content">
                <Header />
                <main className="dashboard-main">{children}</main>
            </div>
        </div>
    );
}
