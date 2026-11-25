import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { STAT_KEYS, STATS } from '@/lib/game';
import { index, update } from '@/routes/admin/pets';
import type { Pet } from '@/types';

export default function EditPet({ pet }: { pet: Pet }) {
    return (
        <>
            <Head title={`Edit ${pet.name}`} />

            <div className="mx-auto w-full max-w-xl space-y-6 p-4 lg:p-6">
                <h1 className="font-pixel text-3xl font-semibold">
                    Edit {pet.name}
                </h1>

                <Form
                    {...update.form(pet)}
                    className="space-y-5 rounded-lg bg-card p-6 pixel-box"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="name">Name</Label>
                                <Input
                                    id="name"
                                    name="name"
                                    defaultValue={pet.name}
                                    maxLength={50}
                                    required
                                />
                                <InputError message={errors.name} />
                            </div>

                            <div className="grid gap-4 sm:grid-cols-2">
                                {STAT_KEYS.map((stat) => (
                                    <div key={stat} className="grid gap-2">
                                        <Label
                                            htmlFor={stat}
                                            className="flex items-center gap-2"
                                        >
                                            <img
                                                src={STATS[stat].icon}
                                                alt=""
                                                className="size-5 pixelated"
                                            />
                                            {STATS[stat].label}
                                        </Label>
                                        <Input
                                            id={stat}
                                            name={stat}
                                            type="number"
                                            defaultValue={pet[stat]}
                                            min={0}
                                            max={100}
                                            required
                                        />
                                        <InputError message={errors[stat]} />
                                    </div>
                                ))}
                            </div>

                            <Button disabled={processing}>Save changes</Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

EditPet.layout = {
    breadcrumbs: [
        {
            title: 'Manage cats',
            href: index(),
        },
    ],
};
