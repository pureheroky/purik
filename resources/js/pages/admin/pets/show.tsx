import { Head, Link, router } from '@inertiajs/react';
import ExperienceBar from '@/components/game/experience-bar';
import PetCharacter from '@/components/game/pet-character';
import PetStage from '@/components/game/pet-stage';
import PetStats from '@/components/game/pet-stats';
import { Button } from '@/components/ui/button';
import { EMOTION_TEXT, getEmotion } from '@/lib/game';
import { destroy, edit, index } from '@/routes/admin/pets';
import { show as showUser } from '@/routes/admin/users';
import type { Pet, User } from '@/types';

export default function ShowPet({
    pet,
    requiredExperience,
}: {
    pet: Pet & { user: User };
    requiredExperience: number;
}) {
    function deletePet() {
        if (
            confirm(
                `Delete ${pet.name}? ${pet.user.name} will have to adopt a new cat.`,
            )
        ) {
            router.delete(destroy.url(pet));
        }
    }

    return (
        <>
            <Head title={pet.name} />

            <div className="mx-auto w-full max-w-xl space-y-6 p-4 lg:p-6">
                <PetStage>
                    <div className="flex flex-col items-center gap-4 p-5">
                        <div className="self-start rounded-md bg-card px-4 py-2 pixel-box">
                            <h1 className="font-pixel text-3xl leading-none font-semibold">
                                {pet.name}
                            </h1>
                            <p className="mt-1 text-sm font-semibold text-muted-foreground">
                                {EMOTION_TEXT[getEmotion(pet)]}
                            </p>
                        </div>
                        <PetCharacter pet={pet} className="size-40" />
                    </div>
                </PetStage>

                <section className="space-y-5 rounded-lg bg-card p-5 pixel-box">
                    <p className="text-sm">
                        Owner:{' '}
                        <Link
                            href={showUser(pet.user)}
                            className="font-semibold hover:underline"
                        >
                            {pet.user.name}
                        </Link>
                    </p>
                    <ExperienceBar
                        level={pet.level}
                        experience={pet.experience}
                        requiredExperience={requiredExperience}
                    />
                    <PetStats pet={pet} />

                    <div className="flex gap-2">
                        <Button asChild className="flex-1">
                            <Link href={edit(pet)}>Edit</Link>
                        </Button>
                        <Button variant="destructive" onClick={deletePet}>
                            Delete
                        </Button>
                    </div>
                </section>

                <Link
                    href={index()}
                    className="inline-block text-sm font-semibold text-muted-foreground underline-offset-4 hover:underline"
                >
                    Back to all cats
                </Link>
            </div>
        </>
    );
}

ShowPet.layout = {
    breadcrumbs: [
        {
            title: 'Manage cats',
            href: index(),
        },
    ],
};
