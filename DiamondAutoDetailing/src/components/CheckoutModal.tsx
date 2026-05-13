import { useState, useEffect, useRef } from "react";
import { CartItem, User } from "../App";

type CheckoutModalProps = {
  open: boolean;
  onClose: () => void;
  cartItems: CartItem[];
  totalPrice: number;
  user: User | null;
  onOrderComplete: () => void;
};

const timeSlots = [
  "8:00 AM", "9:00 AM", "10:00 AM", "11:00 AM",
  "1:00 PM", "2:00 PM", "3:00 PM", "4:00 PM",
];

export default function CheckoutModal({
  open,
  onClose,
  cartItems,
  totalPrice,
  user,
  onOrderComplete,
}: CheckoutModalProps) {
  const [step, setStep] = useState<"details" | "payment" | "success">("details");
  const [date, setDate] = useState("");
  const [time, setTime] = useState("");
  const [address, setAddress] = useState("");
  const [notes, setNotes] = useState("");
  const [payment, setPayment] = useState<"gcash" | "cash" | "card">("cash");
  const [loading, setLoading] = useState(false);
  const ref = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (!open) { setStep("details"); setDate(""); setTime(""); setAddress(""); setNotes(""); }
  }, [open]);

  useEffect(() => {
    if (!open) return;
    const handler = (e: MouseEvent) => {
      if (ref.current && !ref.current.contains(e.target as Node)) onClose();
    };
    document.addEventListener("mousedown", handler);
    return () => document.removeEventListener("mousedown", handler);
  }, [open, onClose]);

  useEffect(() => {
    document.body.style.overflow = open ? "hidden" : "";
    return () => { document.body.style.overflow = ""; };
  }, [open]);

  const handleConfirm = () => {
    setLoading(true);
    setTimeout(() => {
      setLoading(false);
      setStep("success");
    }, 1500);
  };

  if (!open) return null;

  const today = new Date().toISOString().split("T")[0];

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 backdrop-blur-sm px-4 py-6">
      <div
        ref={ref}
        className="w-full max-w-2xl bg-gray-950 border border-gray-800 rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col"
      >
        {/* Header */}
        <div className="flex items-center justify-between px-6 py-5 border-b border-gray-800 bg-gray-900/60">
          <div className="flex items-center gap-3">
            <div className="p-2 rounded-xl bg-blue-600/20 border border-blue-500/30">
              <svg className="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                <path strokeLinecap="round" strokeLinejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <div>
              <h2 className="text-white font-bold text-lg">Book Appointment</h2>
              <p className="text-gray-500 text-xs">
                {step === "details" ? "Step 1 of 2 — Schedule Details" : step === "payment" ? "Step 2 of 2 — Payment" : "Booking Confirmed!"}
              </p>
            </div>
          </div>
          <button onClick={onClose} className="p-2 rounded-full bg-gray-800 hover:bg-gray-700 text-gray-400 hover:text-white transition-colors">
            <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
              <path strokeLinecap="round" strokeLinejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        {/* Progress */}
        {step !== "success" && (
          <div className="px-6 pt-4 pb-2">
            <div className="flex gap-2">
              {["details", "payment"].map((s, i) => (
                <div key={s} className="flex-1 h-1.5 rounded-full overflow-hidden bg-gray-800">
                  <div className={`h-full rounded-full transition-all duration-500 ${
                    (step === "details" && i === 0) || step === "payment"
                      ? "bg-gradient-to-r from-blue-600 to-cyan-500 w-full"
                      : "w-0"
                  }`} />
                </div>
              ))}
            </div>
          </div>
        )}

        <div className="flex-1 overflow-y-auto">
          {/* Success State */}
          {step === "success" && (
            <div className="flex flex-col items-center justify-center py-16 px-6 text-center gap-4">
              <div className="relative">
                <div className="absolute inset-0 rounded-full bg-green-500/20 blur-xl scale-150" />
                <div className="relative w-24 h-24 rounded-full bg-green-500/20 border-2 border-green-500/50 flex items-center justify-center">
                  <svg className="w-12 h-12 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
              </div>
              <h3 className="text-3xl font-extrabold text-white">Booking Confirmed!</h3>
              <p className="text-gray-400 max-w-sm">
                Your appointment has been successfully booked. We'll see you on{" "}
                <span className="text-blue-400 font-semibold">{date}</span> at{" "}
                <span className="text-blue-400 font-semibold">{time}</span>.
              </p>
              <div className="w-full max-w-sm bg-gray-900 border border-gray-800 rounded-2xl p-4 text-left space-y-2 mt-2">
                <h4 className="text-white font-semibold text-sm mb-3">Booking Summary</h4>
                {cartItems.map((item) => (
                  <div key={item.id} className="flex justify-between text-sm">
                    <span className="text-gray-400">{item.name} ×{item.quantity}</span>
                    <span className="text-blue-400 font-semibold">₱{(item.price * item.quantity).toLocaleString()}</span>
                  </div>
                ))}
                <div className="border-t border-gray-700 pt-2 flex justify-between text-white font-bold">
                  <span>Total</span>
                  <span>₱{totalPrice.toLocaleString()}</span>
                </div>
              </div>
              <button
                onClick={onOrderComplete}
                className="mt-4 bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-bold px-8 py-3 rounded-full hover:scale-105 transition-transform shadow-lg shadow-blue-600/30"
              >
                Done
              </button>
            </div>
          )}

          {/* Step 1: Details */}
          {step === "details" && (
            <div className="p-6 space-y-5">
              {/* Order Summary */}
              <div className="bg-gray-900 border border-gray-800 rounded-2xl p-4">
                <h3 className="text-white font-semibold text-sm mb-3 flex items-center gap-2">
                  <svg className="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2}>
                    <path strokeLinecap="round" strokeLinejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                  </svg>
                  Services Selected
                </h3>
                <div className="space-y-2">
                  {cartItems.map((item) => (
                    <div key={item.id} className="flex justify-between text-sm">
                      <span className="text-gray-400">{item.name} ×{item.quantity}</span>
                      <span className="text-blue-400 font-semibold">₱{(item.price * item.quantity).toLocaleString()}</span>
                    </div>
                  ))}
                  <div className="border-t border-gray-700 pt-2 flex justify-between text-white font-bold text-sm">
                    <span>Total</span>
                    <span>₱{totalPrice.toLocaleString()}</span>
                  </div>
                </div>
              </div>

              {/* Customer Info */}
              {user && (
                <div className="flex items-center gap-3 bg-blue-600/10 border border-blue-500/30 rounded-xl p-3">
                  <div className="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {user.name.charAt(0).toUpperCase()}
                  </div>
                  <div>
                    <p className="text-white text-sm font-semibold">{user.name}</p>
                    <p className="text-gray-400 text-xs">{user.email}</p>
                  </div>
                </div>
              )}

              {/* Date & Time */}
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-gray-400 mb-1.5 uppercase tracking-wide">
                    Preferred Date
                  </label>
                  <input
                    type="date"
                    value={date}
                    min={today}
                    onChange={(e) => setDate(e.target.value)}
                    required
                    className="w-full bg-gray-900 border border-gray-700 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 text-white rounded-xl px-4 py-3 text-sm outline-none transition-all [color-scheme:dark]"
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-gray-400 mb-1.5 uppercase tracking-wide">
                    Preferred Time
                  </label>
                  <select
                    value={time}
                    onChange={(e) => setTime(e.target.value)}
                    required
                    className="w-full bg-gray-900 border border-gray-700 focus:border-blue-500 text-white rounded-xl px-4 py-3 text-sm outline-none transition-all"
                  >
                    <option value="">Select time</option>
                    {timeSlots.map((t) => (
                      <option key={t} value={t}>{t}</option>
                    ))}
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-gray-400 mb-1.5 uppercase tracking-wide">
                  Address / Location
                </label>
                <input
                  type="text"
                  value={address}
                  onChange={(e) => setAddress(e.target.value)}
                  required
                  placeholder="Your address or landmark"
                  className="w-full bg-gray-900 border border-gray-700 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 text-white placeholder-gray-600 rounded-xl px-4 py-3 text-sm outline-none transition-all"
                />
              </div>

              <div>
                <label className="block text-xs font-semibold text-gray-400 mb-1.5 uppercase tracking-wide">
                  Special Notes (Optional)
                </label>
                <textarea
                  value={notes}
                  onChange={(e) => setNotes(e.target.value)}
                  rows={3}
                  placeholder="e.g., specific areas to focus on, vehicle color, etc."
                  className="w-full bg-gray-900 border border-gray-700 focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 text-white placeholder-gray-600 rounded-xl px-4 py-3 text-sm outline-none transition-all resize-none"
                />
              </div>

              <button
                onClick={() => setStep("payment")}
                disabled={!date || !time || !address}
                className="w-full bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white font-bold py-3.5 rounded-xl transition-all duration-200 shadow-lg shadow-blue-600/30 hover:scale-[1.02] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
              >
                Continue to Payment →
              </button>
            </div>
          )}

          {/* Step 2: Payment */}
          {step === "payment" && (
            <div className="p-6 space-y-5">
              <div className="bg-gray-900 border border-gray-800 rounded-2xl p-4 space-y-2">
                <h3 className="text-white font-semibold text-sm mb-3">Appointment Details</h3>
                <div className="flex justify-between text-sm">
                  <span className="text-gray-400">Date</span>
                  <span className="text-white font-medium">{date}</span>
                </div>
                <div className="flex justify-between text-sm">
                  <span className="text-gray-400">Time</span>
                  <span className="text-white font-medium">{time}</span>
                </div>
                <div className="flex justify-between text-sm">
                  <span className="text-gray-400">Address</span>
                  <span className="text-white font-medium text-right max-w-[60%]">{address}</span>
                </div>
                <div className="border-t border-gray-700 pt-2 flex justify-between text-white font-bold">
                  <span>Total Amount</span>
                  <span className="text-blue-400">₱{totalPrice.toLocaleString()}</span>
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-gray-400 mb-3 uppercase tracking-wide">
                  Payment Method
                </label>
                <div className="grid grid-cols-3 gap-3">
                  {(["cash", "gcash", "card"] as const).map((method) => (
                    <button
                      key={method}
                      type="button"
                      onClick={() => setPayment(method)}
                      className={`flex flex-col items-center gap-2 p-4 rounded-xl border-2 transition-all duration-200 ${
                        payment === method
                          ? "border-blue-500 bg-blue-600/10 text-blue-400"
                          : "border-gray-700 bg-gray-900 text-gray-400 hover:border-gray-600"
                      }`}
                    >
                      <span className="text-2xl">
                        {method === "cash" ? "💵" : method === "gcash" ? "📱" : "💳"}
                      </span>
                      <span className="text-xs font-semibold uppercase tracking-wide">
                        {method === "cash" ? "Cash" : method === "gcash" ? "GCash" : "Card"}
                      </span>
                    </button>
                  ))}
                </div>
              </div>

              {payment === "gcash" && (
                <div className="bg-blue-600/10 border border-blue-500/30 rounded-xl p-4 text-sm text-blue-300">
                  <p className="font-semibold mb-1">GCash Number:</p>
                  <p className="text-white font-bold text-lg">+63 912 345 6789</p>
                  <p className="text-gray-400 text-xs mt-1">Send exact amount and reference your name.</p>
                </div>
              )}

              {payment === "card" && (
                <div className="space-y-3">
                  <input
                    type="text"
                    placeholder="Card number"
                    maxLength={19}
                    className="w-full bg-gray-900 border border-gray-700 focus:border-blue-500 text-white placeholder-gray-600 rounded-xl px-4 py-3 text-sm outline-none transition-all"
                  />
                  <div className="grid grid-cols-2 gap-3">
                    <input
                      type="text"
                      placeholder="MM / YY"
                      maxLength={5}
                      className="bg-gray-900 border border-gray-700 focus:border-blue-500 text-white placeholder-gray-600 rounded-xl px-4 py-3 text-sm outline-none transition-all"
                    />
                    <input
                      type="text"
                      placeholder="CVV"
                      maxLength={3}
                      className="bg-gray-900 border border-gray-700 focus:border-blue-500 text-white placeholder-gray-600 rounded-xl px-4 py-3 text-sm outline-none transition-all"
                    />
                  </div>
                </div>
              )}

              <div className="flex gap-3 pt-2">
                <button
                  onClick={() => setStep("details")}
                  className="flex-1 bg-gray-800 hover:bg-gray-700 text-white font-semibold py-3.5 rounded-xl transition-colors"
                >
                  ← Back
                </button>
                <button
                  onClick={handleConfirm}
                  disabled={loading}
                  className="flex-[2] flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white font-bold py-3.5 rounded-xl transition-all duration-200 shadow-lg shadow-blue-600/30 hover:scale-[1.02] disabled:opacity-70"
                >
                  {loading ? (
                    <>
                      <svg className="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                      </svg>
                      Confirming...
                    </>
                  ) : (
                    "Confirm Booking ✓"
                  )}
                </button>
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
