/* UniLoop Illustrative Mock Data (D2 Frontend Prototype Only — Not Real Users or Persistence) */
window.UNILOOP_MOCK_DATA = {
  listings: [
    {
      id: 101,
      title: 'Introduction to Algorithms (4th Ed.)',
      category: 'Textbooks',
      mode: 'sell',
      price: 'LKR 3,200',
      swapPreference: null,
      expectedReturn: null,
      subject: 'Computer Science',
      courseCode: 'CS2040',
      condition: 'Good — light pencil notes',
      description: 'Complete hardcover edition used for Data Structures & Algorithms. Clean spine, minor pencil annotations in chapter 4.',
      image: 'assets/images/feature-resources.jpg',
      ownerDisplayName: 'Kasun Perera (Sample Student)',
      createdAt: '2026-12-28',
      status: 'available'
    },
    {
      id: 102,
      title: 'Linear Algebra & Differential Equations Lecture Notes',
      category: 'Lecture Notes',
      mode: 'swap',
      price: null,
      swapPreference: 'Swap for Probability & Statistics notes (MA2010)',
      expectedReturn: null,
      subject: 'Mathematics',
      courseCode: 'MA1020',
      condition: 'Like New — bound print',
      description: 'Full semester neatly structured lecture notes with worked tutorial problems and formula summary sheets.',
      image: 'assets/images/feature-community.jpg',
      ownerDisplayName: 'Nethmi Silva (Sample Student)',
      createdAt: '2026-12-27',
      status: 'available'
    },
    {
      id: 103,
      title: 'Organic Chemistry Lab Manual & Safety Goggles',
      category: 'Lab Manuals',
      mode: 'borrow',
      price: null,
      swapPreference: null,
      expectedReturn: '2027-04-30',
      subject: 'Chemistry',
      courseCode: 'CH1105',
      condition: 'Good — clean pages',
      description: 'Official lab manual with experiment checklists plus spare lab goggles. Available to borrow for the upcoming semester.',
      image: 'assets/images/feature-exchange.jpg',
      ownerDisplayName: 'Dilan Fernando (Sample Student)',
      createdAt: '2026-12-26',
      status: 'available'
    },
    {
      id: 104,
      title: 'Database Systems Past Papers Pack (2021–2025)',
      category: 'Past Papers',
      mode: 'sell',
      price: 'LKR 650',
      swapPreference: null,
      expectedReturn: null,
      subject: 'Information Systems',
      courseCode: 'IS2102',
      condition: 'Very Good',
      description: 'Printed collection of past midterm and final exam papers with personal revision outlines.',
      image: 'assets/images/feature-resources.jpg',
      ownerDisplayName: 'Amaya Jayawardena (Sample Student)',
      createdAt: '2026-12-24',
      status: 'available'
    },
    {
      id: 105,
      title: 'Engineering Drawing Set & Scientific Calculator',
      category: 'Stationery',
      mode: 'borrow',
      price: null,
      swapPreference: null,
      expectedReturn: '2027-03-15',
      subject: 'Civil Engineering',
      courseCode: 'CE1010',
      condition: 'Good — complete kit',
      description: 'Compass, set squares, scale ruler and Casio fx-991EX calculator. Happy to lend for this term.',
      image: 'assets/images/feature-exchange.jpg',
      ownerDisplayName: 'Tharindu Bandara (Sample Student)',
      createdAt: '2026-12-22',
      status: 'reserved'
    },
    {
      id: 106,
      title: 'Principles of Microeconomics (9th Ed.)',
      category: 'Textbooks',
      mode: 'swap',
      price: null,
      swapPreference: 'Swap for Macroeconomics textbook or LKR 2,000 equivalent',
      expectedReturn: null,
      subject: 'Economics',
      courseCode: 'EC1001',
      condition: 'Good — highlighted key terms',
      description: 'Well-kept textbook covering supply/demand, elasticity, market structures and welfare economics.',
      image: 'assets/images/feature-community.jpg',
      ownerDisplayName: 'Sithumi Wijesinghe (Sample Student)',
      createdAt: '2026-12-20',
      status: 'available'
    },
    {
      id: 107,
      title: 'Human Anatomy Flashcards & Study Guide',
      category: 'Other Study Materials',
      mode: 'sell',
      price: 'LKR 1,400',
      swapPreference: null,
      expectedReturn: null,
      subject: 'Health Sciences',
      courseCode: 'HS1040',
      condition: 'Like New',
      description: 'Color-coded anatomy flashcards covering musculoskeletal and nervous systems.',
      image: 'assets/images/feature-resources.jpg',
      ownerDisplayName: 'Ravindu Senanayake (Sample Student)',
      createdAt: '2026-12-18',
      status: 'available'
    },
    {
      id: 108,
      title: 'Software Engineering Design Patterns Workbook',
      category: 'Lecture Notes',
      mode: 'borrow',
      price: null,
      swapPreference: null,
      expectedReturn: '2027-05-10',
      subject: 'Software Engineering',
      courseCode: 'SE3010',
      condition: 'Very Good',
      description: 'Annotated UML diagrams and pattern comparison sheets prepared during third-year coursework.',
      image: 'assets/images/feature-community.jpg',
      ownerDisplayName: 'Ishara De Silva (Sample Student)',
      createdAt: '2026-12-15',
      status: 'available'
    }
  ],

  studentRequests: [
    { id: 'REQ-201', title: 'Introduction to Algorithms (4th Ed.)', owner: 'Kasun Perera', date: '2026-12-28', mode: 'sell', status: 'pending' },
    { id: 'REQ-202', title: 'Organic Chemistry Lab Manual & Safety Goggles', owner: 'Dilan Fernando', date: '2026-12-26', mode: 'borrow', status: 'accepted' },
    { id: 'REQ-203', title: 'Principles of Microeconomics (9th Ed.)', owner: 'Sithumi Wijesinghe', date: '2026-12-21', mode: 'swap', status: 'rejected' },
    { id: 'REQ-204', title: 'Database Systems Past Papers Pack', owner: 'Amaya Jayawardena', date: '2026-12-14', mode: 'sell', status: 'completed' }
  ],

  receivedRequests: [
    { id: 'RCV-301', resource: 'Web Engineering Notes & Cheat Sheets', requester: 'Nadeesha Gamage', date: '2026-12-29', message: 'Hi! Can we meet near the main library after 2 PM?', status: 'pending' },
    { id: 'RCV-302', resource: 'Discrete Mathematics Textbook', requester: 'Supun Rathnayake', date: '2026-12-27', message: 'Interested in swapping for my Operating Systems book.', status: 'pending' },
    { id: 'RCV-303', resource: 'Physics Lab Kit', requester: 'Kavindi Jayasuriya', date: '2026-12-22', message: 'Would love to borrow this until April.', status: 'accepted' }
  ],

  adminUsers: [
    { id: 'USR-01', name: 'Kasun Perera', email: 'kasun.demo@example.edu', role: 'Student', status: 'active', joined: '2026-09-12' },
    { id: 'USR-02', name: 'Nethmi Silva', email: 'nethmi.demo@example.edu', role: 'Student', status: 'active', joined: '2026-09-18' },
    { id: 'USR-03', name: 'Dilan Fernando', email: 'dilan.demo@example.edu', role: 'Student', status: 'active', joined: '2026-10-03' },
    { id: 'USR-04', name: 'Tharindu Bandara', email: 'tharindu.demo@example.edu', role: 'Student', status: 'deactivated', joined: '2026-10-15' },
    { id: 'USR-05', name: 'Admin Demo', email: 'admin.demo@example.edu', role: 'Administrator', status: 'active', joined: '2026-09-01' }
  ],

  adminReports: [
    { id: 'REP-501', reason: 'Unclear exchange terms', listing: 'Engineering Drawing Set & Scientific Calculator', reporter: 'Amaya Jayawardena', date: '2026-12-28', status: 'pending' },
    { id: 'REP-502', reason: 'Duplicate listing', listing: 'Database Systems Past Papers Pack', reporter: 'Kasun Perera', date: '2026-12-25', status: 'reviewed' },
    { id: 'REP-503', reason: 'Incorrect category', listing: 'Human Anatomy Flashcards', reporter: 'Nethmi Silva', date: '2026-12-20', status: 'dismissed' }
  ]
};
