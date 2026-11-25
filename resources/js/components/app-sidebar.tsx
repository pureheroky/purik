import { Link, usePage } from '@inertiajs/react';
import {
    Backpack,
    Cat,
    Gamepad2,
    PackagePlus,
    Store,
    Users,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { game, inventory, shop } from '@/routes';
import { index as items } from '@/routes/admin/items';
import { index as pets } from '@/routes/admin/pets';
import { index as users } from '@/routes/admin/users';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Game',
        href: game(),
        icon: Gamepad2,
    },
    {
        title: 'Shop',
        href: shop(),
        icon: Store,
    },
    {
        title: 'Inventory',
        href: inventory(),
        icon: Backpack,
    },
];

const adminNavItems: NavItem[] = [
    {
        title: 'Manage items',
        href: items(),
        icon: PackagePlus,
    },
    {
        title: 'Manage players',
        href: users(),
        icon: Users,
    },
    {
        title: 'Manage cats',
        href: pets(),
        icon: Cat,
    },
];

export function AppSidebar() {
    const { auth } = usePage().props;

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={game()}>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
                {auth.user.is_admin && (
                    <NavMain label="Admin" items={adminNavItems} />
                )}
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
