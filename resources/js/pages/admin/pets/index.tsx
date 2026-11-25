import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { create, edit, index, show } from '@/routes/admin/pets';
import { show as showUser } from '@/routes/admin/users';
import type { Pet, User } from '@/types';

type PetWithOwner = Pet & { user: User };

export default function PetsIndex({ pets }: { pets: PetWithOwner[] }) {
    return (
        <>
            <Head title="Manage cats" />

            <div className="space-y-6 p-4 lg:p-6">
                <header className="flex flex-wrap items-end justify-between gap-4">
                    <div className="space-y-1">
                        <h1 className="font-pixel text-3xl font-semibold">
                            Manage cats
                        </h1>
                        <p className="text-muted-foreground">
                            Rename cats, refill their needs or give a cat to a
                            player.
                        </p>
                    </div>

                    <Button asChild>
                        <Link href={create()}>New cat</Link>
                    </Button>
                </header>

                <div className="overflow-x-auto rounded-lg bg-card pixel-box">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b-[3px] border-ink bg-muted">
                            <tr>
                                <th className="p-3">Cat</th>
                                <th className="p-3">Owner</th>
                                <th className="p-3">Level</th>
                                <th className="p-3">Adopted</th>
                                <th className="p-3" />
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

                            {pets.map((pet) => (
                                <tr
                                    key={pet.id}
                                    className="border-b border-border last:border-0"
                                >
                                    <td className="p-3">
                                        <Link
                                            href={show(pet)}
                                            className="font-semibold hover:underline"
                                        >
                                            {pet.name}
                                        </Link>
                                    </td>
                                    <td className="p-3">
                                        <Link
                                            href={showUser(pet.user)}
                                            className="hover:underline"
                                        >
                                            {pet.user.name}
                                        </Link>
                                    </td>
                                    <td className="p-3 font-bold">
                                        {pet.level}
                                    </td>
                                    <td className="p-3">
                                        {new Date(
                                            pet.created_at,
                                        ).toLocaleDateString()}
                                    </td>
                                    <td className="p-3 text-right">
                                        <Button
                                            asChild
                                            variant="outline"
                                            size="sm"
                                        >
                                            <Link href={edit(pet)}>Edit</Link>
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

PetsIndex.layout = {
    breadcrumbs: [
        {
            title: 'Manage cats',
            href: index(),
        },
    ],
};
