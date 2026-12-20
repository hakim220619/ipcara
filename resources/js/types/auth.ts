export type User = {
    id: number;
    name: string;
    username: string | null;
    email: string;
    role: 'mahasiswa' | 'admin';
    nim: string | null;
    semester: number | null;
    jenis_kelamin?: 'L' | 'P' | null;
    usia?: number | null;
    no_hp?: string | null;
    program_studi: string | null;
    avatar?: string;
    email_verified_at: string | null;
    two_factor_enabled?: boolean;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type Auth = {
    user: User;
};

export type Passkey = {
    id: number;
    name: string;
    authenticator: string | null;
    created_at_diff: string;
    last_used_at_diff: string | null;
};

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
