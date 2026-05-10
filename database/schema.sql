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


create table if not exists documents (
    id bigserial primary key,
    title varchar(255) not null,
    content text not null,
    created_at timestamptz not null default now(),
    
    search_vector tsvector
);

create index if not exists documents_search_idx on documents using gin(search_vector);

create trigger tsvectorupdate before insert or update
on documents for each row execute function
tsvector_update_trigger(search_vector, 'pg_catalog.russian', title, content);

INSERT INTO documents (title, content) VALUES 
('Основы C++', 'C++ — это компилируемый строго типизированный язык программирования общего назначения.'),
('Умные указатели', 'В современном C++ рекомендуется использовать std::unique_ptr и std::shared_ptr для управления памятью.'),
('Полнотекстовый поиск', 'PostgreSQL предоставляет мощные инструменты для поиска текстов с помощью tsvector и GIN индексов.'),
('Рецепт пиццы', 'Для приготовления вкусной пиццы вам понадобится тесто, томатный соус, сыр моцарелла и пепперони.');