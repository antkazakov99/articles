create table if not exists categories
(
    id int unsigned not null auto_increment,
    slug varchar(255) not null,
    name varchar(255) not null,
    description text not null,

    primary key (id),
    unique (slug)
);

create table if not exists articles
(
    id int unsigned not null auto_increment,
    slug varchar(255) not null,
    name varchar(255) not null,
    description text not null,
    content text not null,
    views int unsigned not null default 0,
    created_at datetime not null default current_timestamp,
    cover_path varchar(255) null,

    primary key (id),
    unique (slug)
);

create table if not exists articles_categories
(
    article_id int unsigned not null,
    category_id int unsigned not null,

    foreign key (article_id) references articles (id) on delete cascade,
    foreign key (category_id) references categories (id) on delete cascade,
    primary key (article_id, category_id)
);
