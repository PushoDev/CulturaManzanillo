export type * from './auth';
export type * from './navigation';
export type * from './ui';

export interface Post {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string;
    featured_image: string | null;
    status: 'draft' | 'published' | 'scheduled';
    published_at: string | null;
    reading_time: number;
    user: User;
    categories: Category[];
    tags: Tag[];
    comments_count?: number;
    created_at: string;
}

export interface Category {
    id: number;
    name: string;
    slug: string;
    posts_count?: number;
}

export interface Tag {
    id: number;
    name: string;
    slug: string;
}

export interface Comment {
    id: number;
    body: string;
    approved: boolean;
    user: User;
    children?: Comment[];
    created_at: string;
}

export interface PaginatedData<T> {
    data: T[];
    links: { url: string | null; label: string; active: boolean }[];
    meta: { current_page: number; last_page: number; total: number };
}
