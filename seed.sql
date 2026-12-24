INSERT INTO
    formateurs (id, nom_prenom, email)
VALUES (
        1,
        'Ahmed Benali',
        'ahmed.benali@gmail.com'
    ),
    (
        2,
        'Sara El Amrani',
        'sara.elamrani@gmail.com'
    ),
    (
        3,
        'Youssef Alaoui',
        'youssef.alaoui@gmail.com'
    ),
    (
        4,
        'Fatima Zahra Idrissi',
        'fatima.idrissi@gmail.com'
    ),
    (
        5,
        'Omar Tazi',
        'omar.tazi@gmail.com'
    );

INSERT INTO
    apprenants (id, nom_prenom, email, classe)
VALUES (
        1,
        'Mohamed Amine',
        'amine@gmail.com',
        'A1'
    ),
    (
        2,
        'Salma Berrada',
        'salma@gmail.com',
        'A1'
    ),
    (
        3,
        'Hamza El Fassi',
        'hamza@gmail.com',
        'A2'
    ),
    (
        4,
        'Imane Chafai',
        'imane@gmail.com',
        'A2'
    ),
    (
        5,
        'Anas Moutaouakil',
        'anas@gmail.com',
        'A1'
    );

INSERT INTO
    sujets (
        id,
        titre,
        categorie,
        difficulte,
        description,
        formateur_id
    )
VALUES (
        1,
        'Introduction to HTML and CSS',
        'front',
        1,
        'Learn the basics of HTML and CSS.',
        1
    ),
    (
        2,
        'JavaScript DOM Manipulation',
        'front',
        2,
        'Understand how to manipulate HTML elements using JavaScript.',
        2
    ),
    (
        3,
        'Introduction to React',
        'front',
        3,
        'Learn components, props and state in React.',
        2
    ),
    (
        4,
        'Introduction to PHP',
        'back',
        1,
        'Discover PHP syntax and server-side programming.',
        3
    ),
    (
        5,
        'Building REST APIs with FastAPI',
        'back',
        3,
        'Create REST APIs using Python and FastAPI.',
        3
    ),
    (
        6,
        'SQL Fundamentals',
        'bdd',
        1,
        'Learn SQL queries, filtering and sorting.',
        4
    ),
    (
        7,
        'SQL JOIN Operations',
        'bdd',
        2,
        'Understand INNER JOIN, LEFT JOIN and RIGHT JOIN.',
        4
    ),
    (
        8,
        'Git and GitHub',
        'outils',
        1,
        'Learn version control and collaborative development.',
        5
    ),
    (
        9,
        'Docker Fundamentals',
        'outils',
        2,
        'Understand containers and Docker basics.',
        5
    ),
    (
        10,
        'Communication Skills for Developers',
        'soft_skills',
        1,
        'Improve communication and presentation skills.',
        1
    );

INSERT INTO
    presentations (
        id,
        apprenant_id,
        sujet_id,
        date_presentation,
        note_sur_20,
        feedback
    )
VALUES (
        1,
        1,
        1,
        '2026-12-10',
        16,
        'Good presentation.'
    ),
    (
        2,
        2,
        2,
        '2026-12-11',
        18,
        'Excellent JavaScript knowledge.'
    ),
    (
        3,
        3,
        6,
        '2026-12-12',
        14,
        'Needs more SQL practice.'
    ),
    (
        4,
        4,
        5,
        '2026-12-13',
        17,
        'Very good API explanation.'
    ),
    (
        5,
        5,
        8,
        '2026-12-14',
        15,
        'Good understanding of Git.'
    ),
    (
        6,
        1,
        7,
        '2026-12-15',
        19,
        'Excellent JOIN explanation.'
    ),
    (
        7,
        2,
        3,
        '2026-12-16',
        13,
        'Needs more React practice.'
    ),
    (
        8,
        3,
        9,
        '2026-12-17',
        16,
        'Good Docker demonstration.'
    );