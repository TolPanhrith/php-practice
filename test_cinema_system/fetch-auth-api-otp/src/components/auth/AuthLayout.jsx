const AuthLayout = ({ children }) => {
    return (
        <div className="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-10">
            <div className="w-full max-w-md">
                {/* Logo */}
                <div className="text-center mb-8">
                    <div className="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-600 text-white font-bold text-xl shadow-lg">
                        S
                    </div>

                    <h1 className="mt-4 text-2xl font-bold text-slate-900">
                        Scoloship
                    </h1>

                    <p className="text-sm text-slate-500 mt-1">
                        Manage your account securely
                    </p>
                </div>

                {children}

                <p className="text-center text-xs text-slate-400 mt-6">
                    © 2026 Scoloship. All rights reserved.
                </p>
            </div>
        </div>
    );
};

export default AuthLayout;