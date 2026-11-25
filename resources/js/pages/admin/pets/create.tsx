import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { create, index, store } from '@/routes/admin/pets';
import type { User } from '@/types';

const fieldClassName =
    'h-9 w-full rounded-md border-2 border-input bg-card px-3 py-1.5 text-base outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 md:text-sm';

export default function CreatePet({
    users,
}: {
    users: Pick<User, 'id' | 'name' | 'email'>[];
}) {
    return (
        <>
            <Head title="New cat" />

            <div className="mx-auto w-full max-w-xl space-y-6 p-4 lg:p-6">
                <div className="space-y-1">
                    <h1 className="font-pixel text-3xl font-semibold">
                        New cat
                    </h1>
                    <p className="text-muted-foreground">
                        Give a cat to a player who does not have one yet.
                    </p>
                </div>

                {users.length === 0 ? (
                    <p className="rounded-lg bg-card p-6 pixel-box">
                        Every player already has a cat.
                    </p>
                ) : (
                    <Form
                        {...store.form()}
                        className="space-y-5 rounded-lg bg-card p-6 pixel-box"
                    >
                        {({ processing, errors }) => (
                            <>
                                <div className="grid gap-2">
                                    <Label htmlFor="user_id">Owner</Label>
                                    <select
                                        id="user_id"
                                        name="user_id"
                                        className={fieldClassName}
                                    >
                                        {users.map((user) => (
                                            <option
                                                key={user.id}
                                                value={user.id}
                                            >
                                                {user.name} ({user.email})
                                            </option>
                                        ))}
                                    </select>
                                    <InputError message={errors.user_id} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="name">Name</Label>
                                    <Input
                                        id="name"
                                        name="name"
                                        maxLength={50}
                                        required
                                    />
                                    <InputError message={errors.name} />
                                </div>

                                <Button disabled={processing}>Give cat</Button>
                            </>
                        )}
                    </Form>
                )}
            </div>
        </>
    );
}

CreatePet.layout = {
    breadcrumbs: [
        {
            title: 'Manage cats',
            href: index(),
        },
        {
            title: 'New cat',
            href: create(),
        },
    ],
};
