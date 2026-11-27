
import React from 'react'

const AuthCard = ({title, description, children}) => {
  return (
        <div className="w-full max-w-md">
            <div className="rounded-2xl bg-white p-8 shadow-xl">
                <div className="mb-8 text-center">
                    <h1 className="text-2xl font-bold text-gray-900">{title}</h1>
                    <p className="mt-2 text-sm text-gray-500">{description}</p>
                </div>

                {children}

            </div>
        </div>
  )
}

export default AuthCard
