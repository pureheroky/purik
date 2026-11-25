import { Head, Link, usePage } from '@inertiajs/react';
import { cn } from '@/lib/utils';
import { leaderboard } from '@/routes';
import { show } from '@/routes/pets';

type LeaderboardPet = {
    id: number;
    name: string;
    level: number;
    experience: number;
    owner_id: number;
    owner_name: string;
};

export default function Leaderboard({
    pets,
    cacheMinutes,
}: {
    pets: LeaderboardPet[];
    cacheMinutes: number;
}) {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Leaderboard" />

            <div className="mx-auto w-full max-w-3xl space-y-6 p-4 lg:p-6">
                <header className="space-y-1">
                    <h1 className="font-pixel text-3xl font-semibold">
                        Leaderboard
                    </h1>
                    <p className="text-muted-foreground">
                        The ten cats with the highest level. Every care action
                        gives XP, so the best looked after cats are on top.
                        Click a cat to see how it is doing right now. The list
                        is updated every {cacheMinutes} minutes.
                    </p>
                </header>

                <div className="overflow-x-auto rounded-lg bg-card pixel-box">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b-[3px] border-ink bg-muted">
                            <tr>
                                <th className="p-3">#</th>
                                <th className="p-3">Cat</th>
                                <th className="p-3">Owner</th>
                                <th className="p-3">Level</th>
                                <th className="p-3">XP</th>
                            </tr>
                        </thead>
                        <tbody>
                            {pets.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={5}
                                        className="p-6 text-center text-muted-foreground"
                                    >
                                        Nobody has adopted a cat yet.
                                    </td>
                                </tr>
                            )}

                            {pets.map((pet, index) => {
                                const isYours = auth.user?.id === pet.owner_id;

                                return (
                                    <tr
                                        key={pet.id}
                                        className={cn(
                                            'border-b border-border last:border-0',
                                            isYours && 'bg-happiness/30',
                                        )}
                                    >
                                        <td className="p-3 font-pixel text-lg font-bold">
                                            {index + 1}
                                        </td>
                                        <td className="p-3">
                                            <Link
                                                href={show(pet)}
                                                className="font-semibold hover:underline"
                                            >
                                                {pet.name}
                                            </Link>
                                        </td>
                                        <td className="p-3">
                                            {pet.owner_name}{' '}
                                            {isYours && '(you)'}
                                        </td>
                                        <td className="p-3 font-bold">
                                            {pet.level}
                                        </td>
                                        <td className="p-3 tabular-nums">
                                            {pet.experience}
                                        </td>
                                    </tr>
                                );
                            })}
                        </tbody>
                    </table>
                </div>
            </div>
        </>
    );
}

Leaderboard.layout = {
    breadcrumbs: [
        {
            title: 'Leaderboard',
            href: leaderboard(),
        },
    ],
};
