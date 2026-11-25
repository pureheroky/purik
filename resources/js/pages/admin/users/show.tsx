import { Head, Link, router, usePage } from '@inertiajs/react';
import ItemImage from '@/components/shop/item-image';
import { Button } from '@/components/ui/button';
import { show as showPet } from '@/routes/admin/pets';
import { destroy, edit, index } from '@/routes/admin/users';
import type { InventoryItem, Pet, User } from '@/types';

type Player = User & {
    pet: Pet | null;
    inventory_items: InventoryItem[];
};

export default function ShowUser({ user }: { user: Player }) {
    const { auth } = usePage().props;
    const isYou = auth.user.id === user.id;

    function deleteUser() {
        if (
            confirm(
                `Delete ${user.name}? Their cat and all their items will be deleted too.`,
            )
        ) {
            router.delete(destroy.url(user));
        }
    }

    return (
        <>
            <Head title={user.name} />

            <div className="mx-auto w-full max-w-xl space-y-6 p-4 lg:p-6">
                <section className="space-y-4 rounded-lg bg-card p-6 pixel-box">
                    <h1 className="font-pixel text-3xl font-semibold">
                        {user.name} {isYou && '(you)'}
                    </h1>

                    <dl className="grid grid-cols-2 gap-1 text-sm">
                        <dt className="text-muted-foreground">Email</dt>
                        <dd className="font-semibold break-all">
                            {user.email}
                        </dd>
                        <dt className="text-muted-foreground">Coins</dt>
                        <dd className="font-semibold">{user.coins}</dd>
                        <dt className="text-muted-foreground">Role</dt>
                        <dd className="font-semibold">
                            {user.is_admin ? 'admin' : 'player'}
                        </dd>
                        <dt className="text-muted-foreground">Joined</dt>
                        <dd className="font-semibold">
                            {new Date(user.created_at).toLocaleDateString()}
                        </dd>
                        <dt className="text-muted-foreground">Cat</dt>
                        <dd className="font-semibold">
                            {user.pet ? (
                                <Link
                                    href={showPet(user.pet)}
                                    className="hover:underline"
                                >
                                    {user.pet.name} (level {user.pet.level})
                                </Link>
                            ) : (
                                'no cat yet'
                            )}
                        </dd>
                    </dl>

                    <div className="flex gap-2">
                        <Button asChild className="flex-1">
                            <Link href={edit(user)}>Edit</Link>
                        </Button>
                        {!isYou && (
                            <Button variant="destructive" onClick={deleteUser}>
                                Delete
                            </Button>
                        )}
                    </div>
                </section>

                <section className="space-y-3">
                    <h2 className="font-pixel text-2xl font-semibold">
                        Inventory
                    </h2>

                    {user.inventory_items.length === 0 ? (
                        <p className="text-sm text-muted-foreground">
                            {user.name} has no items.
                        </p>
                    ) : (
                        <ul className="divide-y divide-border rounded-lg bg-card pixel-box">
                            {user.inventory_items.map((inventoryItem) => (
                                <li
                                    key={inventoryItem.id}
                                    className="flex items-center gap-3 p-3"
                                >
                                    <ItemImage
                                        item={inventoryItem.item}
                                        className="size-8 shrink-0"
                                    />
                                    <span className="flex-1 font-semibold">
                                        {inventoryItem.item.name}
                                    </span>
                                    <span className="font-bold tabular-nums">
                                        x{inventoryItem.quantity}
                                    </span>
                                </li>
                            ))}
                        </ul>
                    )}
                </section>

                <Link
                    href={index()}
                    className="inline-block text-sm font-semibold text-muted-foreground underline-offset-4 hover:underline"
                >
                    Back to all players
                </Link>
            </div>
        </>
    );
}

ShowUser.layout = {
    breadcrumbs: [
        {
            title: 'Manage players',
            href: index(),
        },
    ],
};
