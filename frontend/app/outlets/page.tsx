"use client";
import { useEffect, useState } from 'react';
import Link from 'next/link';

export default function Outlets() {
  const [outlets, setOutlets] = useState([]);

  useEffect(() => {
    const token = localStorage.getItem('token');
    fetch('http://localhost:8000/api/outlets', {
      headers: { 'Authorization': `Bearer ${token}` }
    })
    .then(res => res.json())
    .then(data => setOutlets(data.data || []));
  }, []);

  return (
    <div className="p-8 text-black">
      <Link href="/dashboard" className="text-blue-600 mb-4 inline-block">&larr; Back to Dashboard</Link>
      <h1 className="text-2xl font-bold mb-4">Outlets</h1>
      <table className="w-full bg-white shadow rounded border">
        <thead>
          <tr className="bg-gray-100 border-b">
            <th className="p-4 text-left">Code</th>
            <th className="p-4 text-left">Name</th>
            <th className="p-4 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          {outlets.map((o: { id: number, code: string, name: string, is_active: boolean }) => (
            <tr key={o.id} className="border-b">
              <td className="p-4">{o.code}</td>
              <td className="p-4">{o.name}</td>
              <td className="p-4">{o.is_active ? 'Active' : 'Inactive'}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
