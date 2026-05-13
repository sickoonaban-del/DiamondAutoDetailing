export default function About() {
  const highlights = [
    {
      icon: "💎",
      title: "Premium Products",
      desc: "We use only the highest-grade detailing products for outstanding results.",
    },
    {
      icon: "🔧",
      title: "Expert Technicians",
      desc: "Our certified team has years of hands-on experience with all vehicle types.",
    },
    {
      icon: "⚡",
      title: "Fast Turnaround",
      desc: "Efficient service without compromising quality — back on the road quickly.",
    },
    {
      icon: "🛡️",
      title: "Satisfaction Guaranteed",
      desc: "We're not done until you're 100% happy with the results.",
    },
  ];

  return (
    <section id="about" className="py-24 px-4 bg-gray-900/50">
      <div className="max-w-6xl mx-auto">
        <div className="text-center mb-14">
          <span className="inline-block bg-blue-600/10 border border-blue-500/30 text-blue-400 text-xs font-semibold tracking-widest uppercase px-4 py-1.5 rounded-full mb-4">
            About Us
          </span>
          <h2 className="text-4xl sm:text-5xl font-extrabold text-white mb-5">
            Who We{" "}
            <span className="bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">
              Are
            </span>
          </h2>
          <p className="text-gray-400 max-w-2xl mx-auto text-base leading-relaxed">
            Diamond Auto Detailing provides professional car and motorcycle detailing services.
            We use premium products and modern techniques to make your vehicle look brand new again.
            Our passion is delivering a showroom-quality finish every single time.
          </p>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {highlights.map((h) => (
            <div
              key={h.title}
              className="bg-gray-900 border border-gray-800 hover:border-blue-500/50 rounded-2xl p-6 text-center transition-all duration-300 hover:shadow-xl hover:shadow-blue-900/20 hover:-translate-y-1 group"
            >
              <div className="text-4xl mb-4 group-hover:scale-110 transition-transform duration-200">
                {h.icon}
              </div>
              <h3 className="text-white font-bold text-base mb-2">{h.title}</h3>
              <p className="text-gray-400 text-sm leading-relaxed">{h.desc}</p>
            </div>
          ))}
        </div>

        {/* CTA Banner */}
        <div className="mt-16 relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-900/60 to-cyan-900/40 border border-blue-700/30 p-8 sm:p-12 text-center">
          <div className="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-cyan-500/10" />
          <div className="relative z-10">
            <h3 className="text-3xl font-extrabold text-white mb-3">
              Ready for a{" "}
              <span className="bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">
                Diamond Clean?
              </span>
            </h3>
            <p className="text-gray-300 mb-6 max-w-md mx-auto">
              Browse our services, add to your cart, and book your appointment today.
            </p>
            <a
              href="#services"
              className="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white font-bold px-8 py-3 rounded-full transition-all duration-300 shadow-xl shadow-blue-600/30 hover:scale-105"
            >
              <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                <path strokeLinecap="round" strokeLinejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              Explore Services
            </a>
          </div>
        </div>
      </div>
    </section>
  );
}
