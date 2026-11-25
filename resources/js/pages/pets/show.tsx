import { Head, Link, usePage } from '@inertiajs/react';
import ExperienceBar from '@/components/game/experience-bar';
import PetCharacter from '@/components/game/pet-character';
import PetStage from '@/components/game/pet-stage';
import PetStats from '@/components/game/pet-stats';
import { Button } from '@/components/ui/button';
import { EMOTION_TEXT, getEmotion } from '@/lib/game';
import { game, leaderboard, register } from '@/routes';
import type { Pet } from '@/types';

type Owner = {
    id: number;
    name: string;
};

export default function ShowPet({
    pet,
    requiredExperience,
}: {
    pet: Pet & { user: Owner };
    requiredExperience: number;
}) {
    const { auth } = usePage().props;
    const isYours = auth.user?.id === pet.user.id;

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
                    <div className="space-y-1 text-sm">
                        <p>
                            Owner:{' '}
                            <span className="font-semibold">
                                {pet.user.name}
                            </span>{' '}
                            {isYours && '(you)'}
                        </p>
                        <p className="text-muted-foreground">
                            Adopted on{' '}
                            {new Date(pet.created_at).toLocaleDateString()}
                        </p>
                    </div>

                    <ExperienceBar
                        level={pet.level}
                        experience={pet.experience}
                        requiredExperience={requiredExperience}
                    />
                    <PetStats pet={pet} />

                    {isYours && (
                        <Button asChild className="w-full">
                            <Link href={game()}>Take care of {pet.name}</Link>
                        </Button>
                    )}

                    {!auth.user && (
                        <Button asChild className="w-full">
                            <Link href={register()}>Adopt your own cat</Link>
                        </Button>
                    )}
                </section>

                <Link
                    href={leaderboard()}
                    className="inline-block text-sm font-semibold text-muted-foreground underline-offset-4 hover:underline"
                >
                    Back to the leaderboard
                </Link>
            </div>
        </>
    );
}

ShowPet.layout = {
    breadcrumbs: [
        {
            title: 'Leaderboard',
            href: leaderboard(),
        },
    ],
};
