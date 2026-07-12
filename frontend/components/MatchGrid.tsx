"use client";

import { useEffect, useState } from "react";
import MatchCard from "./MatchCard";

type Suggestion = {
  id: number;
  name: string;
  age: number;
  bio: string;
  interests: { id: number; name: string }[];
};

export default function MatchGrid() {
  const [matches, setMatches] = useState<Suggestion[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    async function loadMatches() {
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/matches/suggestions`, {
          credentials: "include",
        });
        if (!res.ok) throw new Error("Failed to load matches");
        const data = await res.json();
        setMatches(data.data);
      } catch (err) {
        setError(err instanceof Error ? err.message : "Something went wrong");
      } finally {
        setLoading(false);
      }
    }
    loadMatches();
  }, []);

  if (loading) return <p className="text-gray-500">Loading matches...</p>;
  if (error) return <p className="text-red-500">{error}</p>;
  if (matches.length === 0) return <p className="text-gray-500">No matches yet — check back soon.</p>;

  return (
    <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      {matches.map((m) => (
        <MatchCard key={m.id} match={m} />
      ))}
    </div>
  );
}
