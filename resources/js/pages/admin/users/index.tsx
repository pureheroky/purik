import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { create, edit, index, show } from '@/routes/admin/users';
import type { Pet, User } from '@/types';

type Player = User & { pet: Pet | null };

export default function UsersIndex({ users }: { users: Player[] }) {
    return (
        <>
            <Head title="Manage players" />

            <div className="space-y-6 p-4 lg:p-6">
                <header className="flex flex-wrap items-end justify-between gap-4">
                    <div className="space-y-1">
                        <h1 className="font-pixel text-3xl font-semibold">
                            Manage players
                        </h1>
                        <p className="text-muted-foreground">
                            Give coins, make someone an admin or remove an
                            account.
                        </p>
                    </div>

                    <Button asChild>
                        <Link href={create()}>New player</Link>
                    </Button>
                </header>

                <div className="overflow-x-auto rounded-lg bg-card pixel-box">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b-[3px] border-ink bg-muted">
                            <tr>
                                <th className="p-3">Player</th>
                                <th className="p-3">Email</th>
                                <th className="p-3">Cat</th>
                                <th className="p-3">Coins</th>
                                <th className="p-3">Role</th>
                                <th className="p-3" />
                            </tr>
                        </thead>
                        <tbody>
                            {users.map((user) => (
                                <tr
                                    key={user.id}
                                    className="border-b border-border last:border-0"
                                >
                                    <td className="p-3">
                                        <Link
                                            href={show(user)}
                                            className="font-semibold hover:underline"
                                        >
                                            {user.name}
                                        </Link>
                                    </td>
                                    <td className="p-3">{user.email}</td>
                                    <td className="p-3">
                                        {user.pet ? (
                                            `${user.pet.name} (level ${user.pet.level})`
                                        ) : (
                                            <span className="text-muted-foreground">
                                                no cat yet
                                            </span>
                                        )}
                                    </td>
                                    <td className="p-3 font-bold">
                                        {user.coins}
                                    </td>
                                    <td className="p-3">
                                        {user.is_admin ? 'admin' : 'player'}
                                    </td>
                                    <td className="p-3 text-right">
                                        <Button
                                            asChild
                                            variant="outline"
                                            size="sm"
                                        >
                                            <Link href={edit(user)}>Edit</Link>
                                        </Button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </>
    );
}

UsersIndex.layout = {
    breadcrumbs: [
        {
            title: 'Manage players',
            href: index(),
        },
    ],
};
