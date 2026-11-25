import { Form } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { User } from '@/types';
import type { RouteFormDefinition } from '@/wayfinder';

export default function UserForm({
    form,
    user,
    submitLabel,
}: {
    form: RouteFormDefinition<'post'>;
    user?: User;
    submitLabel: string;
}) {
    return (
        <Form {...form} className="space-y-5 rounded-lg bg-card p-6 pixel-box">
            {({ processing, errors }) => (
                <>
                    <div className="grid gap-2">
                        <Label htmlFor="name">Name</Label>
                        <Input
                            id="name"
                            name="name"
                            defaultValue={user?.name}
                            maxLength={255}
                            required
                        />
                        <InputError message={errors.name} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="email">Email</Label>
                        <Input
                            id="email"
                            name="email"
                            type="email"
                            defaultValue={user?.email}
                            maxLength={255}
                            required
                        />
                        <InputError message={errors.email} />
                    </div>

                    {!user && (
                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="grid gap-2">
                                <Label htmlFor="password">Password</Label>
                                <PasswordInput
                                    id="password"
                                    name="password"
                                    autoComplete="new-password"
                                    required
                                />
                                <InputError message={errors.password} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="password_confirmation">
                                    Confirm password
                                </Label>
                                <PasswordInput
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    autoComplete="new-password"
                                    required
                                />
                            </div>
                        </div>
                    )}

                    <div className="grid gap-2">
                        <Label htmlFor="coins">Coins</Label>
                        <Input
                            id="coins"
                            name="coins"
                            type="number"
                            defaultValue={user?.coins ?? 100}
                            min={0}
                            max={100000}
                            required
                        />
                        <InputError message={errors.coins} />
                    </div>

                    <div className="grid gap-2">
                        <div className="flex items-center gap-3">
                            <Checkbox
                                id="is_admin"
                                name="is_admin"
                                value="1"
                                defaultChecked={user?.is_admin}
                            />
                            <Label htmlFor="is_admin">
                                Admin (can open the admin area)
                            </Label>
                        </div>
                        <InputError message={errors.is_admin} />
                    </div>

                    <Button disabled={processing}>{submitLabel}</Button>
                </>
            )}
        </Form>
    );
}
