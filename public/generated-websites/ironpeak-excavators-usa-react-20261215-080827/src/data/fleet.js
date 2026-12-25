export const BRAND = {
  name: 'IronPeak Excavators USA',
  shortName: 'IRONPEAK USA',
  domain: 'ironpeakexcavators.com',
  phone: '(800) 555-0194',
  email: 'sales@ironpeakexcavators.com',
  hq: 'Denver, CO & Salt Lake City, UT',
  ecwidStoreId: '80100025'
};

export const TRUST_STATS = [
  {
    index: '01',
    value: '48 States',
    label: 'Direct Flatbed Freight',
    detail: 'Insured liftgate & RGN dispatch from Mountain West & Midwest hubs'
  },
  {
    index: '02',
    value: 'EPA Tier 4',
    label: 'Certified Powertrains',
    detail: 'Kubota & commercial diesel assemblies compliant nationwide'
  },
  {
    index: '03',
    value: '24-Month',
    label: 'Structural & Hydraulic Warranty',
    detail: 'US-stocked replacement parts shipped same-day before 3:00 PM MT'
  },
  {
    index: '04',
    value: '4.9 / 5.0',
    label: 'Verified Contractor Rating',
    detail: '1,420+ machines deployed to grading, utility, and landscape fleets'
  }
];

export const FLEET_MACHINES = [
  {
    id: 'ip-27x-mini-excavator',
    code: 'IP-EX27',
    category: 'Mini Excavators',
    name: 'IronPeak IP-27X Zero-Tail Mini Excavator',
    tagline: '2.7-Ton precision trenching & tight-access utility excavator with hydraulic thumb',
    price: 26800,
    monthlyEstimate: 498,
    availability: 'In Stock — Denver Yard (6 Units)',
    badge: 'Flagship Excavator',
    summary:
      'Engineered for urban utility contractors, foundation crews, and residential earthwork. Combines a zero-tail swing counterweight with proportional pilot joystick controls, load-sensing piston hydraulics, and an expandable rubber track undercarriage.',
    highlights: [
      'True Zero-Tail Swing geometry for flush wall & fence-line excavation',
      'Auxiliary 2-way proportional hydraulic lines plumbed to dipper stick',
      'Kubota D1105 3-cylinder liquid-cooled EPA Tier 4 Final diesel engine',
      'ROPS/TOPS certified operator canopy with ergonomic dual pilot levers'
    ],
    images: [
      {
        src: '../_assets/excavator-crisp.png',
        label: '3/4 Studio Elevation'
      },
      {
        src: '../_assets/terror-iii-model.png',
        label: 'Boom & Swing Profile'
      },
      {
        src: '../_assets/kuvuo-27-cab-and-controls.webp',
        label: 'Cab & Pilot Controls'
      },
      {
        src: '../_assets/v900-hydraulic-system.webp',
        label: 'Hydraulic Valve Block'
      },
      {
        src: '../_assets/v900-kubota-d1105-engine.webp',
        label: 'Kubota D1105 Engine Bay'
      }
    ],
    specs: {
      operatingWeight: '5,950 lbs (2,700 kg)',
      engine: 'Kubota D1105 3-Cyl Diesel (Tier 4F)',
      horsepower: '24.8 HP @ 2,600 RPM',
      maxDigDepth: '9 ft 4 in (2,845 mm)',
      maxReach: '15 ft 2 in (4,620 mm)',
      breakoutForce: '5,420 lbf (24.1 kN)',
      hydraulicFlow: '15.8 GPM @ 3,190 PSI',
      travelSpeed: '1.5 / 2.8 mph (2-Speed)',
      machineWidth: '59.1 in (1,500 mm)',
      fuelCapacity: '10.6 gal (40 L)',
      couplerType: 'Hydraulic Pin-Grabber Quick Coupler',
      warranty: '24 Mo / 2,000 Hr Powertrain & Hydraulics'
    }
  },
  {
    id: 'ip-v900-track-loader',
    code: 'IP-CTL900',
    category: 'Skid Steer Track Loaders',
    name: 'IronPeak V900 Compact Track Loader',
    tagline: 'High-traction triangular rubber track loader built for grading, snow, and pallet work',
    price: 22900,
    monthlyEstimate: 425,
    availability: 'In Stock — Denver & Columbus (9 Units)',
    badge: 'Best Seller',
    summary:
      'Designed around a rigid high-drive triangular track system that isolates the drive motor from ground shock and maximizes floatation on wet clay, turf, and snow. Universal mini-skid quick-attach plate accepts 40+ commercial implements.',
    highlights: [
      'Triangular high-drive rubber track undercarriage with 4.1 PSI ground pressure',
      '1,980 lb tipping load & 990 lb rated operating capacity at 50% ROC',
      'Triple-pump open-center hydraulic manifold for simultaneous drive & auxiliary flow',
      'Available in Alpine Yellow, Cobalt Blue, Utility Red, and Forestry Green'
    ],
    images: [
      {
        src: '../_assets/v900-compact-track-loader-hero.webp',
        label: 'Field Elevation Profile'
      },
      {
        src: '../_assets/hero-v900-three-colors.png',
        label: 'Multi-Finish Fleet Options'
      },
      {
        src: '../_assets/v900-triangular-track-system.webp',
        label: 'Triangular Track System'
      },
      {
        src: '../_assets/v900-lifting-capacity-poster.webp',
        label: 'Lift Envelope & Capacity'
      },
      {
        src: '../_assets/v900-kubota-d1105-engine.webp',
        label: 'Kubota D1105 Powerplant'
      }
    ],
    specs: {
      operatingWeight: '3,480 lbs (1,580 kg)',
      engine: 'Kubota D1105 3-Cyl Diesel (Tier 4F)',
      horsepower: '24.8 HP @ 3,000 RPM',
      maxDigDepth: 'N/A (78.5 in Hinge Pin Height)',
      maxReach: '28.5 in Dump Reach @ 45°',
      breakoutForce: '3,850 lbf (17.1 kN)',
      hydraulicFlow: '14.5 GPM @ 2,900 PSI',
      travelSpeed: '4.6 mph Hydrostatic',
      machineWidth: '42.5 in (1,080 mm)',
      fuelCapacity: '9.2 gal (35 L)',
      couplerType: 'Universal Skid Quick-Attach Plate',
      warranty: '24 Mo / 2,000 Hr Powertrain & Hydraulics'
    }
  },
  {
    id: 'ip-wl420-wheel-loader',
    code: 'IP-WL420',
    category: 'Wheel Loaders',
    name: 'IronPeak WL-420 Articulated Wheel Loader',
    tagline: '4WD oscillating-frame compact wheel loader with 1.1 yd³ general-purpose bucket',
    price: 34500,
    monthlyEstimate: 642,
    availability: 'In Stock — Salt Lake City (4 Units)',
    badge: '4WD Articulated',
    summary:
      'Built for aggregate yards, nurseries, municipal snow removal, and farm material transfer. Center-pivot 40° articulation delivers tight turning radii without tearing finished asphalt or turf surfaces.',
    highlights: [
      '40° center-pivot articulated steering with oscillating rear axle',
      'Full-time 4WD planetary axles with hydrostatic 2-range transmission',
      'Hydraulic euro/skid quick-hitch for rapid bucket-to-fork transitions',
      'Enclosed ROPS cab option with heater, LED work array, and backup camera'
    ],
    images: [
      {
        src: '../_assets/loader-yellow.png',
        label: 'Safety Yellow Spec'
      },
      {
        src: '../_assets/loader-blue.png',
        label: 'Alpine Cobalt Spec'
      },
      {
        src: '../_assets/loader-red.png',
        label: 'Utility Crimson Spec'
      },
      {
        src: '../_assets/loader-green.png',
        label: 'Forestry Green Spec'
      },
      {
        src: '../_assets/v900-hydraulic-system.webp',
        label: 'Auxiliary Hydraulic Block'
      }
    ],
    specs: {
      operatingWeight: '8,380 lbs (3,800 kg)',
      engine: '4-Cyl Turbo Diesel (EPA Tier 4F)',
      horsepower: '49.6 HP @ 2,400 RPM',
      maxDigDepth: 'N/A (114 in Hinge Pin Height)',
      maxReach: '36.2 in Dump Reach',
      breakoutForce: '7,600 lbf (33.8 kN)',
      hydraulicFlow: '18.5 GPM @ 3,050 PSI',
      travelSpeed: '12.4 mph (2-Range Hydro)',
      machineWidth: '64.5 in (1,640 mm)',
      fuelCapacity: '16.5 gal (62 L)',
      couplerType: 'Hydraulic Euro / SSL Quick-Hitch',
      warranty: '24 Mo / 2,000 Hr Powertrain & Hydraulics'
    }
  },
  {
    id: 'ip-fl35-industrial-forklift',
    code: 'IP-FL35',
    category: 'Forklifts',
    name: 'IronPeak FL-35 Yard & Warehouse Forklift',
    tagline: '7,000 lb capacity 3-stage triplex mast forklift with integrated side-shift',
    price: 24400,
    monthlyEstimate: 454,
    availability: 'In Stock — Denver & Dallas (5 Units)',
    badge: 'Triplex Mast',
    summary:
      'Engineered for lumber yards, steel fabrication shops, and commercial freight docks. Features a wide-view 3-stage mast with full free lift, pneumatic all-terrain tires, and hydraulic side-shift carriage as standard equipment.',
    highlights: [
      '7,000 lb rated load capacity at 24-inch load center',
      '189-inch (15.75 ft) 3-stage triplex mast with full free-lift cylinder',
      'Standard hydraulic side-shift & 48-inch forged Class III pallet forks',
      'Heavy-duty pneumatic lug tires for gravel yards and concrete docks'
    ],
    images: [
      {
        src: '../_assets/fork-blue.jpg',
        label: 'Cobalt Industrial Finish'
      },
      {
        src: '../_assets/fork-yellow.jpg',
        label: 'High-Vis Yard Finish'
      },
      {
        src: '../_assets/fork-red.jpg',
        label: 'Crimson Dock Finish'
      },
      {
        src: '../_assets/v900-lifting-capacity-poster.webp',
        label: 'Load Center Spec Sheet'
      },
      {
        src: '../_assets/v900-kubota-d1105-engine.webp',
        label: 'Serviceable Engine Bay'
      }
    ],
    specs: {
      operatingWeight: '9,480 lbs (4,300 kg)',
      engine: 'Commercial Tier 4F Diesel / Dual-Fuel',
      horsepower: '58.0 HP @ 2,500 RPM',
      maxDigDepth: 'N/A (189 in Max Fork Height)',
      maxReach: '6° Fwd / 12° Back Mast Tilt',
      breakoutForce: '7,000 lb Rated Lift Capacity',
      hydraulicFlow: '16.2 GPM Cascade Side-Shift',
      travelSpeed: '11.8 mph Powershift',
      machineWidth: '48.2 in (1,225 mm)',
      fuelCapacity: '15.8 gal (60 L)',
      couplerType: 'ITA Class III Carriage w/ Side-Shift',
      warranty: '24 Mo / 2,000 Hr Powertrain & Mast'
    }
  }
];

export const ATTACHMENTS = [
  {
    code: 'ATT-01',
    name: 'Hydraulic Auger Drive + 9"/12"/18" Bits',
    compatibility: 'IP-EX27, IP-CTL900',
    flowReq: '10–18 GPM',
    weight: '285 lbs',
    price: '$2,150',
    description:
      'Planetary gearbox earth auger engineered for fence posts, deck footings, and utility poles in rocky or clay soils.'
  },
  {
    code: 'ATT-02',
    name: 'Nitrogen-Charged Hydraulic Concrete Breaker',
    compatibility: 'IP-EX27',
    flowReq: '12–16 GPM',
    weight: '410 lbs',
    price: '$3,290',
    description:
      'High-impact demolition hammer with dual moil/chisel points, nitrogen recharge kit, and vibration-damped side plates.'
  },
  {
    code: 'ATT-03',
    name: '48" Heavy-Duty Root & Brush Grapple',
    compatibility: 'IP-CTL900, IP-WL420',
    flowReq: '12–20 GPM',
    weight: '465 lbs',
    price: '$2,480',
    description:
      'AR400 hardened steel tines with dual independent hydraulic cylinders for clearing storm debris, logs, and concrete chunks.'
  },
  {
    code: 'ATT-04',
    name: '36" Hydraulic Tilt Grading Bucket',
    compatibility: 'IP-EX27',
    flowReq: '8–14 GPM',
    weight: '240 lbs',
    price: '$1,690',
    description:
      '45° left/right hydraulic tilt cylinder for slope shaping, ditch cleaning, and precision swale grading without repositioning.'
  },
  {
    code: 'ATT-05',
    name: '48" Hydraulic Chain Trencher (36" Depth)',
    compatibility: 'IP-CTL900',
    flowReq: '13–18 GPM',
    weight: '520 lbs',
    price: '$3,650',
    description:
      'Carbide-tooth cup/bullet chain assembly for rapid irrigation, fiber-optic conduit, and electrical trenching.'
  },
  {
    code: 'ATT-06',
    name: '72" Hydraulic Angle Snow & Grading Blade',
    compatibility: 'IP-CTL900, IP-WL420',
    flowReq: '10–18 GPM',
    weight: '590 lbs',
    price: '$2,390',
    description:
      '30° hydraulic angling moldboard with trip-edge springs, reversible cutting edge, and adjustable skid shoes.'
  }
];

export const FREIGHT_STEPS = [
  {
    step: '01',
    title: 'Pre-Delivery 64-Point Inspection',
    timing: 'Day 1',
    detail:
      'Every machine undergoes hydraulic pressure testing, fluid sampling, torque-stripe verification, and cold-start diagnostics at our Denver or Salt Lake facility.'
  },
  {
    step: '02',
    title: 'Crate-Free Roll-On Freight Dispatch',
    timing: 'Day 2',
    detail:
      'Loaded onto insured flatbed, step-deck, or enclosed hotshot trailers with chains, wheel chocks, and full-value cargo coverage across all 48 contiguous states.'
  },
  {
    step: '03',
    title: 'Live GPS Tracking & 24-Hr Delivery Call',
    timing: 'Days 3–6',
    detail:
      'Receive carrier BOL, live transit ETA updates, and a mandatory 24-hour advance appointment call before arriving at your shop yard or active jobsite.'
  },
  {
    step: '04',
    title: 'Jobsite Offload & Commissioning Kit',
    timing: 'Delivery Day',
    detail:
      'Driver unloads via ramp or dock. Includes printed US operator manual, filter service kit, grease gun, and direct phone access to our Master Hydraulics Desk.'
  }
];

export const TESTIMONIALS = [
  {
    name: 'Marcus Halvorsen',
    role: 'Principal, Halvorsen Utility & Trenching LLC',
    location: 'Boise, ID',
    machine: 'IP-27X Mini Excavator + Breaker',
    quote:
      'We put 410 hours on our IP-27X doing residential water-main replacements last season. The pilot controls feather smoothly around live gas lines, and Denver parts shipped a spare seal kit overnight when we nicked a hose on rebar.'
  },
  {
    name: 'Elena Vasquez',
    role: 'Operations Director, RedRock Landscape & Hardscape',
    location: 'Albuquerque, NM',
    machine: 'IP-V900 Compact Track Loader (x2)',
    quote:
      'Fitting through 44-inch backyard gates while still lifting full pallets of pavers changed our crew math completely. The triangular tracks barely leave a mark on irrigated sod.'
  },
  {
    name: 'Garrett Callahan',
    role: 'Fleet Manager, Callahan Timber & Supply',
    location: 'Des Moines, IA',
    machine: 'IP-WL420 Wheel Loader & IP-FL35 Forklift',
    quote:
      'Transparent spec sheets, zero surprise dealer prep fees, and both units arrived on a single step-deck trailer four days after wire confirmation. IronPeak runs like a commercial dealer should.'
  }
];

export const ARTICLES = [
  {
    id: 'art-1',
    tag: 'BUYING GUIDE // 01',
    readTime: '6 min read',
    date: 'Nov 2026',
    title: 'Zero-Tail Swing vs. Conventional Mini Excavators: Sizing Hydraulic Flow for Attachments',
    excerpt:
      'How to match auxiliary GPM and operating PSI to augers, breakers, and brush cutters without overheating your hydraulic oil circuit.',
    image: '../_assets/v900-hydraulic-system.webp',
    body: [
      'When evaluating a 2.5-to-3.5 ton mini excavator, contractors often focus exclusively on dig depth and overlook auxiliary hydraulic flow (GPM) and relief pressure (PSI). An undersized auxiliary circuit slows auger torque and stalls hydraulic breakers in reinforced concrete.',
      'IronPeak specifies load-sensing axial piston pumps delivering 15.8 GPM at 3,190 PSI on the IP-27X. This headroom allows you to run a 410 lb nitrogen breaker or 18-inch planetary auger continuously while keeping hydraulic reservoir temperatures below 165°F.',
      'For urban utility and residential work, true zero-tail swing eliminates rear counterweight overhang beyond the track width—protecting fences, masonry walls, and adjacent traffic lanes while maintaining full over-the-side lifting stability.'
    ]
  },
  {
    id: 'art-2',
    tag: 'MAINTENANCE // 02',
    readTime: '5 min read',
    date: 'Oct 2026',
    title: 'The 250-Hour Kubota D1105 Preventive Maintenance Schedule for Commercial Fleets',
    excerpt:
      'A field-tested checklist covering engine oil viscosity, dual-stage air filtration, hydraulic return filters, and track tension tolerances.',
    image: '../_assets/v900-kubota-d1105-engine.webp',
    body: [
      'Consistent 250-hour preventive service is the single highest-ROI habit for compact diesel equipment. On Kubota D1105 Tier 4 Final engines, replace engine oil with 15W-40 CJ-4/CK-4 synthetic blend and swap the spin-on oil and fuel-water separator filters every 250 operating hours.',
      'Inspect the primary air filter element weekly in dusty trenching environments—never blow out the inner safety element with compressed air; replace it at every third outer filter change.',
      'Check rubber track sag every 50 hours by elevating the undercarriage and measuring 15–20 mm of deflection at the center bottom roller. Proper tension prevents de-tracking on side slopes and extends sprocket tooth life by up to 40%.'
    ]
  },
  {
    id: 'art-3',
    tag: 'FLEET ECONOMICS // 03',
    readTime: '7 min read',
    date: 'Sep 2026',
    title: 'Section 179 & Bonus Depreciation: Structuring Heavy Equipment Purchases Before Year-End',
    excerpt:
      'Understanding how commercial contractors deduct 100% of compact machinery and hydraulic attachment purchases under US tax code.',
    image: '../_assets/v900-delivery-4colors.jpg',
    body: [
      'For US contractors, landscaping firms, and agricultural operations, acquiring a compact excavator, track loader, or forklift before December 31 often qualifies for immediate Section 179 expensing—provided the machine is delivered and placed into service within the tax year.',
      'Bundling hydraulic attachments (augers, grapples, breakers, and grading blades) on the same commercial invoice allows your accounting team to depreciate the complete work package together while preserving working capital through 36-to-60 month commercial equipment financing.',
      'IronPeak provides itemized commercial bills of sale, serialized VIN/PIN certificates, and same-week freight dispatch so your equipment is on-site and operational ahead of fiscal deadlines.'
    ]
  }
];

export const FAQ_ITEMS = [
  {
    q: 'Are all IronPeak machines EPA Tier 4 Final compliant for all 50 states, including California?',
    a: 'Yes. Every diesel unit in our Class 5 commercial fleet is powered by EPA Tier 4 Final certified engines (including Kubota D1105 assemblies) with verified emissions placards and serial documentation suitable for nationwide commercial deployment.'
  },
  {
    q: 'How does 48-state freight delivery work if I do not have a loading dock?',
    a: 'No dock is required. We dispatch equipment on low-boy step-decks, dovetail hotshot trailers with hydraulic ramps, or roll-back carriers so the driver can safely unload directly at your commercial yard, farm, or residential jobsite.'
  },
  {
    q: 'Where are replacement parts stocked and how fast do they ship?',
    a: 'Wear parts, filters, seal kits, tracks, cylinders, and starter/alternator assemblies are stocked in our Denver, CO and Salt Lake City, UT warehouses. Orders placed before 3:00 PM Mountain Time ship same-day via UPS Ground, 2-Day Air, or Next-Day Air.'
  },
  {
    q: 'Can I finance a machine with attachments on a single commercial agreement?',
    a: 'Yes. We partner with national commercial equipment lenders offering 36-to-60 month terms for established LLCs and sole proprietors, with $0 down options for qualified buyers. Attachments can be bundled on the same purchase order.'
  },
  {
    q: 'What is covered under the 24-Month / 2,000-Hour IronPeak Warranty?',
    a: 'Our commercial warranty covers major structural weldments (boom, stick, mainframe), engine block & internal powertrain components, hydraulic pumps, drive motors, and main control valves against manufacturing defects.'
  },
  {
    q: 'Can I inspect a machine in person or request a live video walkaround?',
    a: 'Absolutely. You can schedule an in-person yard demo in Denver or Salt Lake City, or request a live cold-start and hydraulic function video walkaround showing the exact serialized unit before dispatch.'
  }
];
