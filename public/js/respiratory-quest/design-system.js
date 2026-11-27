export const respiratoryQuestDesign = {
  identity: 'cute-anatomical-pixel-rpg',
  palette: { tissue: '#f5a9c8', coral: '#e77b87', mucosa: '#f18b98', airway: '#fff0e8', oxygen: '#9bdcf0', carbonDioxide: '#b9a5e8', ink: '#34466d', highlight: '#ffd875' },
  rules: ['Every walkable environment depicts connected respiratory anatomy.', 'No gardens, forests, fantasy dungeons, or unrelated decoration.', 'Use coherent 16px PNG tiles and sprite sheets on a shared pixel grid.', 'Do not use vector diagrams as gameplay scenery.', 'Top-down uses four-way movement and a following camera.', 'Side-scrolling uses horizontal movement, gravity, jumping, and a following camera.', 'Camera changes only at explicit level transitions.'],
  levels: [
    { id: 1, organ: 'Rongga hidung', camera: 'top-down', environment: 'paired nasal passages, septum, mucosal walls, conchae, vestibular hairs, mucus', status: 'prototype' },
    { id: 2, organ: 'Faring', camera: 'side-scroll', environment: 'connected throat passage from nasal/oral openings toward larynx', status: 'locked' },
    { id: 3, organ: 'Laring', camera: 'side-scroll', environment: 'laryngeal structure, vocal folds and continuous airway to trachea', status: 'locked' },
    { id: 4, organ: 'Trakea', camera: 'side-scroll', environment: 'long airway tube with repeated cartilage rings', status: 'locked' },
    { id: 5, organ: 'Bronkus', camera: 'top-down', environment: 'tracheal split into right and left bronchus, both leading into lungs', status: 'locked' },
    { id: 6, organ: 'Bronkiolus', camera: 'top-down', environment: 'progressively smaller connected airway branches ending at alveolar sacs', status: 'locked' },
    { id: 7, organ: 'Alveolus', camera: 'top-down', environment: 'alveolar sacs beside capillary network with O2/CO2 diffusion simulation', status: 'locked' }
  ]
};
