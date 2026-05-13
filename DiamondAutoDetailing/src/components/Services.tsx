import { useState } from "react";
import { CartItem } from "../App";

type ServiceItem = {
  id: number;
  name: string;
  description: string;
  price: number;
  category: string;
  icon: string;
  popular?: boolean;
};

const carServices: ServiceItem[] = [
  { id: 1, name: "Exterior Wash", description: "Complete exterior cleaning and shine with premium soap and rinse.", price: 299, category: "Car", icon: "🚗", popular: true },
  { id: 2, name: "Interior Detailing", description: "Deep cleaning for seats, dashboard, and all interior surfaces.", price: 499, category: "Car", icon: "🪑" },
  { id: 3, name: "Full Car Detailing", description: "Complete interior and exterior detailing package for a brand-new feel.", price: 999, category: "Car", icon: "✨", popular: true },
  { id: 4, name: "Engine Bay Cleaning", description: "Safe, professional cleaning for all engine components.", price: 399, category: "Car", icon: "⚙️" },
  { id: 5, name: "Paint Protection", description: "Premium nano-coating that protects your paint from the elements.", price: 1299, category: "Car", icon: "🛡️", popular: true },
  { id: 6, name: "Headlight Restoration", description: "Restore clarity to cloudy, yellowed headlights.", price: 249, category: "Car", icon: "💡" },
  { id: 7, name: "Wax and Polish", description: "Professional multi-stage wax for a deep mirror shine.", price: 449, category: "Car", icon: "💎" },
  { id: 8, name: "Odor Removal", description: "Eliminate stubborn unwanted smells from inside your car.", price: 349, category: "Car", icon: "🌿" },
];

const motoServices: ServiceItem[] = [
  { id: 9, name: "Motorcycle Exterior Wash", description: "Thorough wash for motorcycles and scooters.", price: 199, category: "Motorcycle", icon: "🏍️", popular: true },
  { id: 10, name: "Chain Cleaning & Lube", description: "Clean and lubricate your bike's chain for smooth riding.", price: 149, category: "Motorcycle", icon: "⛓️" },
  { id: 11, name: "Helmet Cleaning", description: "Sanitize and clean helmets, visors, and pads.", price: 99, category: "Motorcycle", icon: "🪖" },
  { id: 12, name: "Motorcycle Engine Detailing", description: "Safe and effective cleaning for motorcycle engines.", price: 299, category: "Motorcycle", icon: "🔧" },
  { id: 13, name: "Paint Touch-Up", description: "Repair scratches and restore your bike's paint finish.", price: 499, category: "Motorcycle", icon: "🎨" },
  { id: 14, name: "Wheel & Rim Cleaning", description: "Deep clean tires and rims for a polished show-room look.", price: 179, category: "Motorcycle", icon: "⭕" },
  { id: 15, name: "Leather Seat Care", description: "Condition and clean motorcycle leather seats.", price: 199, category: "Motorcycle", icon: "🛞" },
  { id: 16, name: "Motorcycle Odor Removal", description: "Eliminate unpleasant odors from helmets and storage.", price: 149, category: "Motorcycle", icon: "🌸" },
];

type ServicesProps = {
  addToCart: (item: Omit<CartItem, "quantity">) => void;
  cartItems: CartItem[];
};

function ServiceCard({
  service,
  onAdd,
  inCart,
}: {
  service: ServiceItem;
  onAdd: () => void;
  inCart: boolean;
}) {
  const [added, setAdded] = useState(false);

  const handleAdd = () => {
    onAdd();
    setAdded(true);
    setTimeout(() => setAdded(false), 1500);
  };

  return (
    <div className="relative group bg-gray-900 border border-gray-800 hover:border-blue-500/60 rounded-2xl p-5 flex flex-col gap-3 transition-all duration-300 hover:shadow-xl hover:shadow-blue-900/30 hover:-translate-y-1">
      {service.popular && (
        <span className="absolute top-3 right-3 bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full tracking-wide">
          POPULAR
        </span>
      )}
      <div className="text-3xl">{service.icon}</div>
      <div>
        <h3 className="text-white font-bold text-base leading-snug">{service.name}</h3>
        <p className="text-gray-400 text-sm mt-1 leading-relaxed">{service.description}</p>
      </div>
      <div className="flex items-center justify-between mt-auto pt-2 border-t border-gray-800">
        <span className="text-lg font-extrabold bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">
          ₱{service.price.toLocaleString()}
        </span>
        <button
          onClick={handleAdd}
          className={`flex items-center gap-1.5 text-sm font-semibold px-4 py-1.5 rounded-full transition-all duration-200 ${
            added || inCart
              ? "bg-green-500/20 text-green-400 border border-green-500/40"
              : "bg-blue-600/20 text-blue-400 border border-blue-500/40 hover:bg-blue-600 hover:text-white hover:border-blue-600 hover:scale-105"
          }`}
        >
          {added ? (
            <>
              <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2.5}>
                <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
              </svg>
              Added!
            </>
          ) : (
            <>
              <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                <path strokeLinecap="round" strokeLinejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              {inCart ? "Add More" : "Add to Cart"}
            </>
          )}
        </button>
      </div>
    </div>
  );
}

export default function Services({ addToCart, cartItems }: ServicesProps) {
  const [tab, setTab] = useState<"Car" | "Motorcycle">("Car");

  const services = tab === "Car" ? carServices : motoServices;

  return (
    <section id="services" className="py-24 px-4 bg-gray-950">
      <div className="max-w-7xl mx-auto">
        {/* Header */}
        <div className="text-center mb-12">
          <span className="inline-block bg-blue-600/10 border border-blue-500/30 text-blue-400 text-xs font-semibold tracking-widest uppercase px-4 py-1.5 rounded-full mb-4">
            Our Services
          </span>
          <h2 className="text-4xl sm:text-5xl font-extrabold text-white mb-4">
            Premium{" "}
            <span className="bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">
              Detailing
            </span>{" "}
            Services
          </h2>
          <p className="text-gray-400 max-w-xl mx-auto text-base">
            Choose from our wide range of professional auto detailing services. Add to cart and book your appointment seamlessly.
          </p>
        </div>

        {/* Tabs */}
        <div className="flex items-center justify-center mb-10">
          <div className="bg-gray-900 border border-gray-800 rounded-full p-1 flex gap-1">
            {(["Car", "Motorcycle"] as const).map((t) => (
              <button
                key={t}
                onClick={() => setTab(t)}
                className={`flex items-center gap-2 px-6 py-2 rounded-full text-sm font-semibold transition-all duration-200 ${
                  tab === t
                    ? "bg-gradient-to-r from-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-600/30"
                    : "text-gray-400 hover:text-white"
                }`}
              >
                {t === "Car" ? "🚗" : "🏍️"} {t} Services
              </button>
            ))}
          </div>
        </div>

        {/* Service Cards Grid */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          {services.map((service) => (
            <ServiceCard
              key={service.id}
              service={service}
              inCart={cartItems.some((i) => i.id === service.id)}
              onAdd={() =>
                addToCart({
                  id: service.id,
                  name: service.name,
                  price: service.price,
                  category: service.category,
                })
              }
            />
          ))}
        </div>
      </div>
    </section>
  );
}
