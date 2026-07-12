import MatchGrid from "@/components/MatchGrid";

export default function MatchesPage() {
  return (
    <main className="mx-auto max-w-6xl px-4 py-8">
      <h1 className="mb-6 text-2xl font-semibold">Your Matches</h1>
      <MatchGrid />
    </main>
  );
}
