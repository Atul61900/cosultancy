// Photography is sourced from Pexels (free licence). Swap IDs here to change imagery site-wide.
export const img = (id: number, w = 1280, h = 900, ext: "jpeg" | "png" = "jpeg") =>
  `https://images.pexels.com/photos/${id}/pexels-photo-${id}.${ext}?auto=compress&cs=tinysrgb&fit=crop&w=${w}&h=${h}`;

export const IMG = {
  // Home & generic
  heroMain: img(9473064, 1400, 1100),
  heroSecondary: img(7683897, 640, 640),
  whyChoose: img(18870246, 1000, 1200),
  ctaCampus: img(34494497, 2000, 1000),
  library: img(8199558, 1200, 800),
  library2: img(6549913, 1200, 800),
  studentsStairs: img(8199169, 1200, 800),
  dorm: img(5158945, 1200, 800),
  graduation: img(8093039, 1200, 800),
  counsellor: img(8199767, 1200, 800),
  // Page heroes
  destinationsHero: img(36122577, 2000, 900),
  universitiesHero: img(37598465, 2000, 900),
  coursesHero: img(6549913, 2000, 900),
  servicesHero: img(3184666, 2000, 900),
  aboutHero: img(29651627, 2000, 1000),
  contactHero: img(38532251, 2000, 900),
  loginSide: img(10707290, 1200, 1600),
  registerSide: img(34937657, 1200, 1600),
  // About
  aboutOffice: img(39219914, 1200, 900),
  aboutMeeting: img(5918206, 1200, 900),
  aboutApproach: img(8962373, 1200, 900),
  // Services
  svcCareer: img(8199661, 1200, 1000),
  svcSelection: img(7718746, 1200, 1000),
  svcApplication: img(8962373, 1200, 1000),
  svcVisa: img(39356213, 1200, 1000),
  svcScholarship: img(8093039, 1200, 1000),
  svcDeparture: img(1201995, 1200, 1000),
  svcTest: img(8199178, 1200, 800),
  testPrepHero: img(8199178, 2000, 900),
};
