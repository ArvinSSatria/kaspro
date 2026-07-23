"use client";
import { useEffect, useState } from 'react';
import Link from 'next/link';
import { useRouter } from 'next/navigation';

export default function Dashboard() {
  const [user, setUser] = useState<{ name: string, email: string } | null>(null);
  const router = useRouter();

  useEffect(() => {
    const token = localStorage.getItem('token');
    if (!token) {
      router.push('/login');
      return;
    }
    
    fetch('http://localhost:8000/api/me', {
      headers: { 'Authorization': `Bearer ${token}` }
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        setUser(data.data);
      } else {
        localStorage.removeItem('token');
        router.push('/login');
      }
    })
    .catch(() => {
        localStorage.removeItem('token');
        router.push('/login');
    });
  }, [router]);

  return (
    <div className="p-8 text-black">
      <h1 className="text-3xl font-bold mb-4">Dashboard</h1>
      {user ? (
        <div className="mb-8 p-4 bg-green-100 rounded">
          <p>Welcome, {user.name} ({user.email})</p>
        </div>
      ) : (
        <p>Loading...</p>
      )}
      
      <div className="flex gap-4">
        <Link href="/outlets" className="px-4 py-2 bg-blue-600 text-white rounded">Manage Outlets</Link>
        <Link href="/warehouses" className="px-4 py-2 bg-blue-600 text-white rounded">Manage Warehouses</Link>
        <button onClick={() => {
            localStorage.removeItem('token');
            router.push('/login');
        }} className="px-4 py-2 bg-red-600 text-white rounded">Logout</button>
      </div>
    </div>
  );
}
