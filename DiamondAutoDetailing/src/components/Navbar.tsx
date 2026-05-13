import { useState } from "react";
import { User } from "../App";

type NavbarProps = {
  cartCount: number;
  cartBounce: boolean;
  onCartOpen: () => void;
  onAuthOpen: () => void;
  user: User | null;
  onLogout: () => void;
};

export default function Navbar({
  cartCount,
  cartBounce,
  onCartOpen,
  onAuthOpen,
  user,
  onLogout,
}: NavbarProps) {
  const [menuOpen, setMenuOpen] = useState(false);
  const [dropdownOpen, setDropdownOpen] = useState(false);

  return (
    <header className="fixed top-0 left-0 right-0 z-50 bg-gray-950/90 backdrop-blur-md border-b border-blue-900/40 shadow-lg shadow-blue-950/30">
      <nav className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        {/* Logo + Brand */}
        <div className="flex items-center gap-3">
          <img
            src="/logo.png"
            alt="Diamond Auto Detailing Logo"
            className="h-10 w-10 rounded-full object-cover ring-2 ring-blue-500 shadow-lg shadow-blue-500/40"
          />
          <span className="text-lg font-bold tracking-wide bg-gradient-to-r from-blue-400 via-cyan-300 to-blue-500 bg-clip-text text-transparent hidden sm:block">
            Diamond Auto Detailing
          </span>
        </div>

        {/* Center Nav Links */}
        <ul className="hidden md:flex items-center gap-8 text-sm font-medium">
          <li>
            <a
              href="#about"
              className="text-gray-300 hover:text-blue-400 transition-colors duration-200 tracking-wide"
            >
              About
            </a>
          </li>
          <li>
            <a
              href="#services"
              className="text-gray-300 hover:text-blue-400 transition-colors duration-200 tracking-wide"
            >
              Services
            </a>
          </li>
        </ul>

        {/* Right Icons */}
        <div className="flex items-center gap-3">
          {/* Sign Up Button */}
          {!user && (
            <button
              onClick={onAuthOpen}
              className="hidden sm:flex items-center gap-2 bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white text-sm font-semibold px-4 py-2 rounded-full transition-all duration-200 shadow-lg shadow-blue-600/30 hover:shadow-blue-500/50 hover:scale-105"
            >
              Sign Up
            </button>
          )}

          {/* Cart Icon */}
          <button
            onClick={onCartOpen}
            className={`relative p-2 rounded-full bg-gray-800 hover:bg-gray-700 border border-gray-700 hover:border-blue-500 transition-all duration-200 hover:scale-110 group ${
              cartBounce ? "animate-bounce" : ""
            }`}
            title="Cart / Billing"
          >
            <svg
              className="w-5 h-5 text-gray-300 group-hover:text-blue-400 transition-colors"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              strokeWidth={2}
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
              />
            </svg>
            {cartCount > 0 && (
              <span className="absolute -top-1 -right-1 bg-blue-500 text-white text-[10px] font-bold rounded-full h-4 w-4 flex items-center justify-center shadow shadow-blue-500/50 animate-pulse">
                {cartCount}
              </span>
            )}
          </button>

          {/* Account Icon */}
          <div className="relative">
            <button
              onClick={() => (user ? setDropdownOpen(!dropdownOpen) : onAuthOpen())}
              className="p-2 rounded-full bg-gray-800 hover:bg-gray-700 border border-gray-700 hover:border-blue-500 transition-all duration-200 hover:scale-110 group"
              title={user ? "Account" : "Sign In"}
            >
              {user ? (
                <div className="w-5 h-5 rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-[10px] font-bold text-white">
                  {user.name.charAt(0).toUpperCase()}
                </div>
              ) : (
                <svg
                  className="w-5 h-5 text-gray-300 group-hover:text-blue-400 transition-colors"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  strokeWidth={2}
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  />
                </svg>
              )}
            </button>

            {/* User Dropdown */}
            {dropdownOpen && user && (
              <div className="absolute right-0 mt-2 w-48 bg-gray-900 border border-gray-700 rounded-xl shadow-2xl shadow-blue-950/50 py-2 z-50">
                <div className="px-4 py-2 border-b border-gray-700">
                  <p className="text-xs text-gray-400">Signed in as</p>
                  <p className="text-sm font-semibold text-white truncate">{user.name}</p>
                </div>
                <button
                  onClick={() => {
                    onLogout();
                    setDropdownOpen(false);
                  }}
                  className="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-800 hover:text-red-300 transition-colors"
                >
                  Sign Out
                </button>
              </div>
            )}
          </div>

          {/* Mobile Menu Toggle */}
          <button
            className="md:hidden p-2 rounded-lg bg-gray-800 hover:bg-gray-700 border border-gray-700 transition-colors"
            onClick={() => setMenuOpen(!menuOpen)}
          >
            <svg className="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
              {menuOpen ? (
                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
              ) : (
                <path strokeLinecap="round" strokeLinejoin="round" d="M4 6h16M4 12h16M4 18h16" />
              )}
            </svg>
          </button>
        </div>
      </nav>

      {/* Mobile Menu */}
      {menuOpen && (
        <div className="md:hidden bg-gray-950/95 border-t border-gray-800 px-4 py-4 space-y-3">
          <a
            href="#about"
            onClick={() => setMenuOpen(false)}
            className="block text-gray-300 hover:text-blue-400 py-2 text-sm font-medium border-b border-gray-800"
          >
            About
          </a>
          <a
            href="#services"
            onClick={() => setMenuOpen(false)}
            className="block text-gray-300 hover:text-blue-400 py-2 text-sm font-medium border-b border-gray-800"
          >
            Services
          </a>
          {!user && (
            <button
              onClick={() => { onAuthOpen(); setMenuOpen(false); }}
              className="w-full bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-semibold px-4 py-2.5 rounded-full mt-2"
            >
              Sign Up
            </button>
          )}
        </div>
      )}
    </header>
  );
}
