type MatchCardProps = {
  match: {
    id: number;
    name: string;
    age: number;
    bio: string;
    interests: { id: number; name: string }[];
  };
};

export default function MatchCard({ match }: MatchCardProps) {
  return (
    <div className="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
      <div className="p-5">
        <div className="flex items-baseline justify-between">
          <h2 className="text-lg font-semibold">{match.name}</h2>
          <span className="text-sm text-gray-500">{match.age}</span>
        </div>
        <p className="mt-2 line-clamp-3 text-sm text-gray-600">{match.bio}</p>
        <div className="mt-3 flex flex-wrap gap-2">
          {match.interests.map((i) => (
            <span
              key={i.id}
              className="rounded-full bg-pink-50 px-2.5 py-1 text-xs font-medium text-pink-600"
            >
              {i.name}
            </span>
          ))}
        </div>
      </div>
    </div>
  );
}
