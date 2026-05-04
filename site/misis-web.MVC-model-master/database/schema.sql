create table if not exists users (
    id bigserial primary key,
    login varchar(20) not null unique,
    password text not null,
    name varchar(40) not null,
    created_at timestamptz not null default now()
);

create table if not exists userssec (
    id bigserial primary key,
    login varchar(20) not null unique,
    password text not null,
    name varchar(40) not null,
    created_at timestamptz not null default now()
);
