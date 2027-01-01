-- Sahel Innov : schéma PostgreSQL (version 1.0)

CREATE TABLE users (
    id             BIGSERIAL PRIMARY KEY,
    name           VARCHAR(150) NOT NULL,
    email          VARCHAR(255) NOT NULL,
    password       VARCHAR(255) NOT NULL,
    telephone      VARCHAR(30),
    role           VARCHAR(20) NOT NULL DEFAULT 'porteur'
                   CHECK (role IN ('porteur', 'mentor', 'administrateur')),
    remember_token VARCHAR(100),
    created_at     TIMESTAMP,
    updated_at     TIMESTAMP
);
-- RG01 : un seul compte par adresse, sans tenir compte de la casse
CREATE UNIQUE INDEX users_email_unique ON users (LOWER(email));

CREATE TABLE domaines (
    id         BIGSERIAL PRIMARY KEY,
    nom        VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE TABLE projets (
    id          BIGSERIAL PRIMARY KEY,
    porteur_id  BIGINT NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    mentor_id   BIGINT REFERENCES users(id) ON DELETE SET NULL,
    domaine_id  BIGINT NOT NULL REFERENCES domaines(id) ON DELETE RESTRICT,
    titre       VARCHAR(200) NOT NULL,
    resume      TEXT NOT NULL,
    equipe      TEXT NOT NULL,
    statut      VARCHAR(20) NOT NULL DEFAULT 'brouillon'
                CHECK (statut IN ('brouillon', 'soumis', 'valide', 'rejete')),
    motif_rejet TEXT,
    image       VARCHAR(255),
    document    VARCHAR(255),
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP,
    -- RG05 : tout rejet comporte un motif
    CONSTRAINT rejet_motive CHECK (statut <> 'rejete' OR NULLIF(TRIM(motif_rejet), '') IS NOT NULL),
    -- RG08 : mentor seulement sur un projet validé
    CONSTRAINT mentor_si_valide CHECK (mentor_id IS NULL OR statut = 'valide')
);
CREATE INDEX projets_porteur_idx ON projets (porteur_id);
CREATE INDEX projets_mentor_idx  ON projets (mentor_id);
CREATE INDEX projets_filtre_idx  ON projets (statut, domaine_id);

CREATE TABLE jalons (
    id         BIGSERIAL PRIMARY KEY,
    projet_id  BIGINT NOT NULL REFERENCES projets(id) ON DELETE CASCADE,
    titre      VARCHAR(200) NOT NULL,
    echeance   DATE,
    termine    BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
CREATE INDEX jalons_projet_idx ON jalons (projet_id);

CREATE TABLE commentaires (
    id         BIGSERIAL PRIMARY KEY,
    jalon_id   BIGINT NOT NULL REFERENCES jalons(id) ON DELETE CASCADE,
    auteur_id  BIGINT NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    contenu    TEXT NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
CREATE INDEX commentaires_jalon_idx ON commentaires (jalon_id);

CREATE TABLE demandes_contact (
    id         BIGSERIAL PRIMARY KEY,
    projet_id  BIGINT NOT NULL REFERENCES projets(id) ON DELETE CASCADE,
    nom        VARCHAR(150) NOT NULL,
    email      VARCHAR(255) NOT NULL,
    message    TEXT NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
CREATE INDEX demandes_projet_idx ON demandes_contact (projet_id);
