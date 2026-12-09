// src/data/content.js
// Treści podstron "O nas" i "Rekrutacja". Źródło: ulotka Młodzieżowego Ośrodka Socjoterapii
// (szkoła podstawowa, klasy VI-VIII). Opis systemu prewencyjnego - z dawnej zakładki "System pracy".

// --- O nas ---
export const about = {
  intro:
    'Młodzieżowy Ośrodek Socjoterapii w Różanymstoku jest placówką opiekuńczo-wychowawczą o charakterze socjalizacyjnym.',

  forWhomTitle: 'Dla kogo jest ten ośrodek?',
  forWhom: [
    'dla uczniów klas VI-VIII szkoły podstawowej,',
    'dla młodzieży szkoły zawodowej,',
    'mających problemy z nauką i regularnym uczęszczaniem do szkoły,',
    'doświadczających trudności w relacjach z rówieśnikami i rodziną,',
    'mających problemy z przestrzeganiem zasad i norm społecznych.',
  ],

  // "Pracujemy w oparciu o:" - `text` to akapity, `pillars` (opcjonalnie) to lista z pogrubionym początkiem.
  methodsTitle: 'Pracujemy w oparciu o:',
  methods: [
    {
      icon: 'HeartHandshake',
      title: 'System prewencyjny',
      lead: 'System prewencyjny księdza Bosko opiera się na trzech podstawowych filarach:',
      pillars: [
        {
          name: 'Rozum',
          text: 'poprzez wprowadzenie jasnych zasad pomaga wychowankom w zrozumieniu konsekwencji własnych działań i dokonywaniu właściwych wyborów życiowych.',
        },
        {
          name: 'Religia',
          text: 'rozwija u młodego człowieka wartości moralne, a także uczy odpowiedzialności i szacunku dla drugiego człowieka.',
        },
        {
          name: 'Miłość wychowawcza',
          text: 'okazywanie troski, życzliwości i zainteresowania. Młody człowiek powinien nie tylko wiedzieć, ale i czuć, że wychowawca chce jego dobra.',
        },
      ],
      text: [
        'System prewencyjny w wychowaniu polega na zapobieganiu trudnościom poprzez budowanie dobrej relacji wychowawczej opartej na szacunku do drugiego człowieka, jasnych zasadach, rozmowie i pozytywnym wzmacnianiu zachowań. Ważną cechą tej metody jest obecność wychowawcy w życiu wychowanków. Nie ogranicza się on do wydawania poleceń, lecz towarzyszy im, rozmawia z nimi i daje dobry przykład. Dzięki temu uczy ich, jak unikać trudnych sytuacji w przyszłości.',
        'Ważnym aspektem jest stała współpraca z rodziną, która jest najważniejsza w życiu każdego człowieka.',
      ],
    },
    {
      icon: 'Target',
      title: 'Terapię skoncentrowaną na rozwiązaniach',
      text: [
        'Młody człowiek ma w sobie zasoby i możliwości, które pozwalają mu poradzić sobie z własnymi problemami. Rolą terapeuty i wychowawcy jest pomóc mu je odkryć.',
      ],
    },
    {
      icon: 'MessagesSquare',
      title: 'Dialog motywacyjny',
      text: ['To sposób prowadzenia rozmowy, który pomaga człowiekowi odnaleźć własną motywację do zmiany.'],
    },
    {
      icon: 'HandHeart',
      title: 'Wolontariat',
      text: ['Uwrażliwia na trudności, z jakimi borykają się ludzie wokół nas, i uczy wdzięczności za to, co mamy.'],
    },
    {
      icon: 'Brain',
      title: 'Biofeedback',
      text: [
        'Pozwala uzyskać większą kontrolę nad pracą mózgu, dzięki czemu można lepiej radzić sobie z rozkojarzeniem czy stanami lękowymi.',
      ],
    },
  ],

  // "Oferujemy zajęcia z zakresu:" - `text` może być pusty (na ulotce "Grupa kulinarna" nie ma opisu).
  activitiesTitle: 'Oferujemy zajęcia z zakresu:',
  activities: [
    {
      icon: 'Tent',
      title: 'Zajęcia cyrkowe',
      text: 'Pomagają w koncentracji uwagi, niwelują objawy ADHD oraz zaburzeń lękowych, wzmacniają poczucie własnej wartości.',
    },
    {
      icon: 'Music',
      title: 'Capoeira',
      text: 'Daje wszechstronny rozwój fizyczny, muzyczny oraz społeczny. Łączy w sobie elementy sztuki, tańca, akrobatyki i brazylijskiej kultury.',
    },
    {
      icon: 'ChessKnight',
      title: 'Jazda konna',
      text: 'Wspiera budowanie odpowiedzialności i samodyscypliny, a także uczy cierpliwości i empatii. Pomaga w redukcji napięcia i stresu.',
    },
    {
      icon: 'Mountain',
      title: 'Survival',
      text: 'Pomaga przełamywać własne ograniczenia, zwiększa pewność siebie i odporność psychiczną. Daje możliwość przeżycia prawdziwej przygody.',
    },
    { icon: 'ChefHat', title: 'Grupa kulinarna', text: '' },
  ],

  facilitiesTitle: 'Posiadamy:',
  facilities: ['własną stadninę koni', 'boiska i siłownię', 'salę gimnastyczną', 'stawy rybne', 'aulę widowiskowo-teatralną'],
};

// --- Rekrutacja: "Jak zostać przyjętym do ośrodka?" ---
export const admission = {
  title: 'Jak zostać przyjętym do ośrodka?',
  text: 'Przyjęcie do ośrodka jest na wniosek i prośbę rodziców. Potrzebne są:',
  steps: [
    {
      icon: 'FileText',
      title: 'Podanie',
      text: 'Podanie o przyjęcie z podpisem obojga rodziców (opiekunów prawnych).',
    },
    {
      icon: 'ClipboardList',
      title: 'Orzeczenie',
      text: 'Orzeczenie o potrzebie kształcenia specjalnego z uwagi na zagrożenie niedostosowaniem społecznym. Wydaje je na wniosek rodziców Poradnia Psychologiczno-Pedagogiczna.',
    },
    {
      icon: 'MessagesSquare',
      title: 'Rozmowa kwalifikacyjna',
      text: 'Umówienie się rodziców wraz z kandydatem na rozmowę kwalifikacyjną.',
    },
    {
      icon: 'FolderOpen',
      title: 'Pozostałe dokumenty',
      text: 'Wszelka inna potrzebna dokumentacja będzie wskazana po rozmowie z rodzicami i kandydatem.',
    },
  ],
};
