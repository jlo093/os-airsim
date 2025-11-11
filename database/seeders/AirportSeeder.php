<?php

namespace Database\Seeders;

use App\Models\Airport;
use App\Models\Country;
use Illuminate\Database\Seeder;

class AirportSeeder extends Seeder
{
    public function run(): void
    {
        $airports = [
            // United States
            ['name' => 'John F. Kennedy International Airport', 'iata_code' => 'JFK', 'icao_code' => 'KJFK', 'city' => 'New York', 'country' => 'US', 'latitude' => 40.6413, 'longitude' => -73.7781, 'timezone' => 'America/New_York', 'elevation_ft' => 13, 'traffic_level' => 9],
            ['name' => 'Los Angeles International Airport', 'iata_code' => 'LAX', 'icao_code' => 'KLAX', 'city' => 'Los Angeles', 'country' => 'US', 'latitude' => 33.9425, 'longitude' => -118.4081, 'timezone' => 'America/Los_Angeles', 'elevation_ft' => 125, 'traffic_level' => 9],
            ['name' => 'Chicago O\'Hare International Airport', 'iata_code' => 'ORD', 'icao_code' => 'KORD', 'city' => 'Chicago', 'country' => 'US', 'latitude' => 41.9742, 'longitude' => -87.9073, 'timezone' => 'America/Chicago', 'elevation_ft' => 672],
            ['name' => 'Miami International Airport', 'iata_code' => 'MIA', 'icao_code' => 'KMIA', 'city' => 'Miami', 'country' => 'US', 'latitude' => 25.7959, 'longitude' => -80.2870, 'timezone' => 'America/New_York', 'elevation_ft' => 8],
            ['name' => 'Dallas/Fort Worth International Airport', 'iata_code' => 'DFW', 'icao_code' => 'KDFW', 'city' => 'Dallas', 'country' => 'US', 'latitude' => 32.8998, 'longitude' => -97.0403, 'timezone' => 'America/Chicago', 'elevation_ft' => 607],
            ['name' => 'San Francisco International Airport', 'iata_code' => 'SFO', 'icao_code' => 'KSFO', 'city' => 'San Francisco', 'country' => 'US', 'latitude' => 37.6213, 'longitude' => -122.3790, 'timezone' => 'America/Los_Angeles', 'elevation_ft' => 13],
            ['name' => 'Denver International Airport', 'iata_code' => 'DEN', 'icao_code' => 'KDEN', 'city' => 'Denver', 'country' => 'US', 'latitude' => 39.8617, 'longitude' => -104.6731, 'timezone' => 'America/Denver', 'elevation_ft' => 5431],
            ['name' => 'Seattle-Tacoma International Airport', 'iata_code' => 'SEA', 'icao_code' => 'KSEA', 'city' => 'Seattle', 'country' => 'US', 'latitude' => 47.4502, 'longitude' => -122.3088, 'timezone' => 'America/Los_Angeles', 'elevation_ft' => 131],
            ['name' => 'Las Vegas Harry Reid International Airport', 'iata_code' => 'LAS', 'icao_code' => 'KLAS', 'city' => 'Las Vegas', 'country' => 'US', 'latitude' => 36.0840, 'longitude' => -115.1537, 'timezone' => 'America/Los_Angeles', 'elevation_ft' => 2181],
            ['name' => 'Boston Logan International Airport', 'iata_code' => 'BOS', 'icao_code' => 'KBOS', 'city' => 'Boston', 'country' => 'US', 'latitude' => 42.3656, 'longitude' => -71.0096, 'timezone' => 'America/New_York', 'elevation_ft' => 20],

            // United Kingdom
            ['name' => 'London Heathrow Airport', 'iata_code' => 'LHR', 'icao_code' => 'EGLL', 'city' => 'London', 'country' => 'GB', 'latitude' => 51.4700, 'longitude' => -0.4543, 'timezone' => 'Europe/London', 'elevation_ft' => 83, 'traffic_level' => 9],
            ['name' => 'London Gatwick Airport', 'iata_code' => 'LGW', 'icao_code' => 'EGKK', 'city' => 'London', 'country' => 'GB', 'latitude' => 51.1537, 'longitude' => -0.1821, 'timezone' => 'Europe/London', 'elevation_ft' => 202, 'traffic_level' => 8],
            ['name' => 'Manchester Airport', 'iata_code' => 'MAN', 'icao_code' => 'EGCC', 'city' => 'Manchester', 'country' => 'GB', 'latitude' => 53.3539, 'longitude' => -2.2750, 'timezone' => 'Europe/London', 'elevation_ft' => 257, 'traffic_level' => 7],
            ['name' => 'London Stansted Airport', 'iata_code' => 'STN', 'icao_code' => 'EGSS', 'city' => 'London', 'country' => 'GB', 'latitude' => 51.8860, 'longitude' => 0.2389, 'timezone' => 'Europe/London', 'elevation_ft' => 348, 'traffic_level' => 8],
            ['name' => 'Edinburgh Airport', 'iata_code' => 'EDI', 'icao_code' => 'EGPH', 'city' => 'Edinburgh', 'country' => 'GB', 'latitude' => 55.9500, 'longitude' => -3.3725, 'timezone' => 'Europe/London', 'elevation_ft' => 135, 'traffic_level' => 7],
            ['name' => 'Birmingham Airport', 'iata_code' => 'BHX', 'icao_code' => 'EGBB', 'city' => 'Birmingham', 'country' => 'GB', 'latitude' => 52.4539, 'longitude' => -1.7480, 'timezone' => 'Europe/London', 'elevation_ft' => 325, 'traffic_level' => 6],
            ['name' => 'Aberdeen International Airport', 'iata_code' => 'ABZ', 'icao_code' => 'EGPD', 'city' => 'Aberdeen', 'country' => 'GB', 'latitude' => 57.2019, 'longitude' => -2.1978, 'timezone' => 'Europe/London', 'elevation_ft' => 215, 'traffic_level' => 5],
            ['name' => 'Inverness Airport', 'iata_code' => 'INV', 'icao_code' => 'EGPE', 'city' => 'Inverness', 'country' => 'GB', 'latitude' => 57.5425, 'longitude' => -4.0475, 'timezone' => 'Europe/London', 'elevation_ft' => 31, 'traffic_level' => 3],
            ['name' => 'Dundee Airport', 'iata_code' => 'DND', 'icao_code' => 'EGPN', 'city' => 'Dundee', 'country' => 'GB', 'latitude' => 56.4525, 'longitude' => -3.0258, 'timezone' => 'Europe/London', 'elevation_ft' => 17, 'traffic_level' => 1],
            ['name' => 'Glasgow Prestwick Airport', 'iata_code' => 'PIK', 'icao_code' => 'EGPK', 'city' => 'Prestwick', 'country' => 'GB', 'latitude' => 55.5094, 'longitude' => -4.5867, 'timezone' => 'Europe/London', 'elevation_ft' => 65, 'traffic_level' => 3],
            ['name' => 'Stornoway Airport', 'iata_code' => 'SYY', 'icao_code' => 'EGPO', 'city' => 'Stornoway', 'country' => 'GB', 'latitude' => 58.2161, 'longitude' => -6.3300, 'timezone' => 'Europe/London', 'elevation_ft' => 26, 'traffic_level' => 2],
            ['name' => 'Benbecula Airport', 'iata_code' => 'BEB', 'icao_code' => 'EGPL', 'city' => 'Benbecula', 'country' => 'GB', 'latitude' => 57.4811, 'longitude' => -7.3617, 'timezone' => 'Europe/London', 'elevation_ft' => 19, 'traffic_level' => 2],
            ['name' => 'Barra Airport', 'iata_code' => 'BRR', 'icao_code' => 'EGPR', 'city' => 'Barra', 'country' => 'GB', 'latitude' => 57.0228, 'longitude' => -7.4431, 'timezone' => 'Europe/London', 'elevation_ft' => 5, 'traffic_level' => 1],
            ['name' => 'Campbeltown Airport', 'iata_code' => 'CAL', 'icao_code' => 'EGEC', 'city' => 'Campbeltown', 'country' => 'GB', 'latitude' => 55.4372, 'longitude' => -5.6864, 'timezone' => 'Europe/London', 'elevation_ft' => 42, 'traffic_level' => 1],
            ['name' => 'Islay Airport', 'iata_code' => 'ILY', 'icao_code' => 'EGPI', 'city' => 'Islay', 'country' => 'GB', 'latitude' => 55.6819, 'longitude' => -6.2567, 'timezone' => 'Europe/London', 'elevation_ft' => 56, 'traffic_level' => 1],
            ['name' => 'Tiree Airport', 'iata_code' => 'TRE', 'icao_code' => 'EGPU', 'city' => 'Tiree', 'country' => 'GB', 'latitude' => 56.4992, 'longitude' => -6.8691, 'timezone' => 'Europe/London', 'elevation_ft' => 38, 'traffic_level' => 1],
            ['name' => 'Kirkwall Airport', 'iata_code' => 'KOI', 'icao_code' => 'EGPA', 'city' => 'Kirkwall', 'country' => 'GB', 'latitude' => 58.9578, 'longitude' => -2.9047, 'timezone' => 'Europe/London', 'elevation_ft' => 50, 'traffic_level' => 2],
            ['name' => 'Papa Westray Airport', 'iata_code' => 'PPW', 'icao_code' => 'EGEP', 'city' => 'Papa Westray', 'country' => 'GB', 'latitude' => 59.3517, 'longitude' => -2.9003, 'timezone' => 'Europe/London', 'elevation_ft' => 91, 'traffic_level' => 1],
            ['name' => 'Westray Airport', 'iata_code' => 'WRY', 'icao_code' => 'EGEW', 'city' => 'Westray', 'country' => 'GB', 'latitude' => 59.3503, 'longitude' => -2.9500, 'timezone' => 'Europe/London', 'elevation_ft' => 29, 'traffic_level' => 1],
            ['name' => 'Stronsay Airport', 'iata_code' => 'SOY', 'icao_code' => 'EGER', 'city' => 'Stronsay', 'country' => 'GB', 'latitude' => 59.1553, 'longitude' => -2.6414, 'timezone' => 'Europe/London', 'elevation_ft' => 39, 'traffic_level' => 1],
            ['name' => 'Sanday Airport', 'iata_code' => 'NDY', 'icao_code' => 'EGES', 'city' => 'Sanday', 'country' => 'GB', 'latitude' => 59.2503, 'longitude' => -2.5767, 'timezone' => 'Europe/London', 'elevation_ft' => 69, 'traffic_level' => 1],
            ['name' => 'Eday Airport', 'iata_code' => 'EOI', 'icao_code' => 'EGEY', 'city' => 'Eday', 'country' => 'GB', 'latitude' => 59.1906, 'longitude' => -2.7722, 'timezone' => 'Europe/London', 'elevation_ft' => 10, 'traffic_level' => 1],
            ['name' => 'North Ronaldsay Airport', 'iata_code' => 'NRL', 'icao_code' => 'EGEN', 'city' => 'North Ronaldsay', 'country' => 'GB', 'latitude' => 59.3675, 'longitude' => -2.4344, 'timezone' => 'Europe/London', 'elevation_ft' => 10, 'traffic_level' => 1],
            ['name' => 'Sumburgh Airport', 'iata_code' => 'LSI', 'icao_code' => 'EGPB', 'city' => 'Sumburgh', 'country' => 'GB', 'latitude' => 59.8789, 'longitude' => -1.2956, 'timezone' => 'Europe/London', 'elevation_ft' => 20, 'traffic_level' => 3],
            ['name' => 'Lerwick/Tingwall Airport', 'iata_code' => 'LWK', 'icao_code' => 'EGET', 'city' => 'Lerwick', 'country' => 'GB', 'latitude' => 60.1922, 'longitude' => -1.2436, 'timezone' => 'Europe/London', 'elevation_ft' => 86, 'traffic_level' => 1],
            ['name' => 'Oban Airport', 'iata_code' => 'OBN', 'icao_code' => 'EGEO', 'city' => 'Oban', 'country' => 'GB', 'latitude' => 56.4635, 'longitude' => -5.3997, 'timezone' => 'Europe/London', 'elevation_ft' => 20, 'traffic_level' => 2],
            ['name' => "Wick John O'Groats Airport", 'iata_code' => 'WIC', 'icao_code' => 'EGPC', 'city' => 'Wick', 'country' => 'GB', 'latitude' => 58.4589, 'longitude' => -3.0931, 'timezone' => 'Europe/London', 'elevation_ft' => 126, 'traffic_level' => 1],

            // Germany
            ['name' => 'Frankfurt Airport', 'iata_code' => 'FRA', 'icao_code' => 'EDDF', 'city' => 'Frankfurt', 'country' => 'DE', 'latitude' => 50.0379, 'longitude' => 8.5622, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 364, 'traffic_level' => 9],
            ['name' => 'Munich Airport', 'iata_code' => 'MUC', 'icao_code' => 'EDDM', 'city' => 'Munich', 'country' => 'DE', 'latitude' => 48.3538, 'longitude' => 11.7861, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1487, 'traffic_level' => 9],
            ['name' => 'Berlin Brandenburg Airport', 'iata_code' => 'BER', 'icao_code' => 'EDDB', 'city' => 'Berlin', 'country' => 'DE', 'latitude' => 52.3667, 'longitude' => 13.5033, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 157, 'traffic_level' => 8],
            ['name' => 'Düsseldorf Airport', 'iata_code' => 'DUS', 'icao_code' => 'EDDL', 'city' => 'Düsseldorf', 'country' => 'DE', 'latitude' => 51.2895, 'longitude' => 6.7668, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 147, 'traffic_level' => 8],
            ['name' => 'Hamburg Airport', 'iata_code' => 'HAM', 'icao_code' => 'EDDH', 'city' => 'Hamburg', 'country' => 'DE', 'latitude' => 53.6304, 'longitude' => 9.9882, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 53, 'traffic_level' => 8],
            ['name' => 'Cologne Bonn Airport', 'iata_code' => 'CGN', 'icao_code' => 'EDDK', 'city' => 'Cologne', 'country' => 'DE', 'latitude' => 50.8659, 'longitude' => 7.1427, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 302, 'traffic_level' => 7],
            ['name' => 'Stuttgart Airport', 'iata_code' => 'STR', 'icao_code' => 'EDDS', 'city' => 'Stuttgart', 'country' => 'DE', 'latitude' => 48.6899, 'longitude' => 9.2219, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1276, 'traffic_level' => 7],
            ['name' => 'Hanover Airport', 'iata_code' => 'HAJ', 'icao_code' => 'EDDV', 'city' => 'Hanover', 'country' => 'DE', 'latitude' => 52.4611, 'longitude' => 9.6853, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 183, 'traffic_level' => 6],
            ['name' => 'Nuremberg Airport', 'iata_code' => 'NUE', 'icao_code' => 'EDDN', 'city' => 'Nuremberg', 'country' => 'DE', 'latitude' => 49.4987, 'longitude' => 11.0669, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1046, 'traffic_level' => 6],
            ['name' => 'Dortmund Airport', 'iata_code' => 'DTM', 'icao_code' => 'EDLW', 'city' => 'Dortmund', 'country' => 'DE', 'latitude' => 51.5183, 'longitude' => 7.6122, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 425, 'traffic_level' => 6],
            ['name' => 'Leipzig/Halle Airport', 'iata_code' => 'LEJ', 'icao_code' => 'EDDP', 'city' => 'Leipzig', 'country' => 'DE', 'latitude' => 51.4239, 'longitude' => 12.2364, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 465, 'traffic_level' => 6],
            ['name' => 'Dresden Airport', 'iata_code' => 'DRS', 'icao_code' => 'EDDC', 'city' => 'Dresden', 'country' => 'DE', 'latitude' => 51.1328, 'longitude' => 13.7672, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 755, 'traffic_level' => 5],
            ['name' => 'Bremen Airport', 'iata_code' => 'BRE', 'icao_code' => 'EDDW', 'city' => 'Bremen', 'country' => 'DE', 'latitude' => 53.0475, 'longitude' => 8.7867, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 14, 'traffic_level' => 6],
            ['name' => 'Münster Osnabrück Airport', 'iata_code' => 'FMO', 'icao_code' => 'EDDG', 'city' => 'Münster', 'country' => 'DE', 'latitude' => 52.1347, 'longitude' => 7.6847, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 160, 'traffic_level' => 5],
            ['name' => 'Frankfurt-Hahn Airport', 'iata_code' => 'HHN', 'icao_code' => 'EDFH', 'city' => 'Hahn', 'country' => 'DE', 'latitude' => 49.9487, 'longitude' => 7.2639, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1649, 'traffic_level' => 6],
            ['name' => 'Weeze Airport', 'iata_code' => 'NRN', 'icao_code' => 'EDLV', 'city' => 'Weeze', 'country' => 'DE', 'latitude' => 51.6024, 'longitude' => 6.1421, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 106, 'traffic_level' => 5],
            ['name' => 'Memmingen Airport', 'iata_code' => 'FMM', 'icao_code' => 'EDJA', 'city' => 'Memmingen', 'country' => 'DE', 'latitude' => 47.9888, 'longitude' => 10.2394, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 2077, 'traffic_level' => 5],
            ['name' => 'Paderborn Lippstadt Airport', 'iata_code' => 'PAD', 'icao_code' => 'EDLP', 'city' => 'Paderborn', 'country' => 'DE', 'latitude' => 51.6141, 'longitude' => 8.6163, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 699, 'traffic_level' => 5],
            ['name' => 'Karlsruhe/Baden-Baden Airport', 'iata_code' => 'FKB', 'icao_code' => 'EDSB', 'city' => 'Baden-Baden', 'country' => 'DE', 'latitude' => 48.7794, 'longitude' => 8.0805, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 408, 'traffic_level' => 5],
            ['name' => 'Friedrichshafen Airport', 'iata_code' => 'FDH', 'icao_code' => 'EDNY', 'city' => 'Friedrichshafen', 'country' => 'DE', 'latitude' => 47.6713, 'longitude' => 9.5115, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1365, 'traffic_level' => 4],
            ['name' => 'Saarbrücken Airport', 'iata_code' => 'SCN', 'icao_code' => 'EDDR', 'city' => 'Saarbrücken', 'country' => 'DE', 'latitude' => 49.2147, 'longitude' => 7.1095, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1058, 'traffic_level' => 4],
            ['name' => 'Erfurt-Weimar Airport', 'iata_code' => 'ERF', 'icao_code' => 'EDDE', 'city' => 'Erfurt', 'country' => 'DE', 'latitude' => 50.9798, 'longitude' => 10.9581, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1020, 'traffic_level' => 4],
            ['name' => 'Rostock-Laage Airport', 'iata_code' => 'RLG', 'icao_code' => 'ETNL', 'city' => 'Rostock', 'country' => 'DE', 'latitude' => 53.9182, 'longitude' => 12.2783, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 138, 'traffic_level' => 4],
            ['name' => 'Kassel Airport', 'iata_code' => 'KSF', 'icao_code' => 'EDVK', 'city' => 'Kassel', 'country' => 'DE', 'latitude' => 51.4142, 'longitude' => 9.3777, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 918, 'traffic_level' => 3],
            ['name' => 'Sylt Airport', 'iata_code' => 'GWT', 'icao_code' => 'EDXW', 'city' => 'Westerland', 'country' => 'DE', 'latitude' => 54.9132, 'longitude' => 8.3405, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 51, 'traffic_level' => 3],
            ['name' => 'Lübeck Airport', 'iata_code' => 'LBC', 'icao_code' => 'EDHL', 'city' => 'Lübeck', 'country' => 'DE', 'latitude' => 53.8055, 'longitude' => 10.7192, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 53, 'traffic_level' => 3],
            ['name' => 'Kiel-Holtenau Airport', 'iata_code' => 'KEL', 'icao_code' => 'EDHK', 'city' => 'Kiel', 'country' => 'DE', 'latitude' => 54.3794, 'longitude' => 10.1453, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 102, 'traffic_level' => 3],
            ['name' => 'Braunschweig-Wolfsburg Airport', 'iata_code' => 'BWE', 'icao_code' => 'EDVE', 'city' => 'Braunschweig', 'country' => 'DE', 'latitude' => 52.3192, 'longitude' => 10.5561, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 295, 'traffic_level' => 3],
            ['name' => 'Göttingen Airport', 'iata_code' => 'GXE', 'icao_code' => 'EDVG', 'city' => 'Göttingen', 'country' => 'DE', 'latitude' => 51.5458, 'longitude' => 9.9567, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1181, 'traffic_level' => 2],
            ['name' => 'Siegerland Airport', 'iata_code' => 'SGE', 'icao_code' => 'EDGS', 'city' => 'Siegen', 'country' => 'DE', 'latitude' => 50.7078, 'longitude' => 8.0831, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1966, 'traffic_level' => 3],
            ['name' => 'Augsburg Airport', 'iata_code' => 'AGB', 'icao_code' => 'EDMA', 'city' => 'Augsburg', 'country' => 'DE', 'latitude' => 48.4253, 'longitude' => 10.9317, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1516, 'traffic_level' => 3],
            ['name' => 'Magdeburg-Cochstedt Airport', 'iata_code' => 'CSO', 'icao_code' => 'EDBC', 'city' => 'Magdeburg', 'country' => 'DE', 'latitude' => 51.8564, 'longitude' => 11.4203, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 597, 'traffic_level' => 2],
            ['name' => 'Hof-Plauen Airport', 'iata_code' => 'HOQ', 'icao_code' => 'EDQM', 'city' => 'Hof', 'country' => 'DE', 'latitude' => 50.2886, 'longitude' => 11.8567, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1959, 'traffic_level' => 2],
            ['name' => 'Bayreuth Airport', 'iata_code' => 'BYU', 'icao_code' => 'EDQD', 'city' => 'Bayreuth', 'country' => 'DE', 'latitude' => 49.9853, 'longitude' => 11.6400, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 1601, 'traffic_level' => 2],
            ['name' => 'Mannheim City Airport', 'iata_code' => 'MHG', 'icao_code' => 'EDFM', 'city' => 'Mannheim', 'country' => 'DE', 'latitude' => 49.4733, 'longitude' => 8.5142, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 308, 'traffic_level' => 3],
            ['name' => 'Wiesbaden Army Airfield', 'iata_code' => 'WIE', 'icao_code' => 'ETOU', 'city' => 'Wiesbaden', 'country' => 'DE', 'latitude' => 50.0500, 'longitude' => 8.3250, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 461, 'traffic_level' => 2],
            ['name' => 'Heringsdorf Airport', 'iata_code' => 'HDF', 'icao_code' => 'EDAH', 'city' => 'Heringsdorf', 'country' => 'DE', 'latitude' => 53.8786, 'longitude' => 14.1525, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 93, 'traffic_level' => 3],
            ['name' => 'Norderney Airport', 'iata_code' => 'NRD', 'icao_code' => 'EDWY', 'city' => 'Norderney', 'country' => 'DE', 'latitude' => 53.7069, 'longitude' => 7.2300, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 7, 'traffic_level' => 2],
            ['name' => 'Juist Airport', 'iata_code' => 'JUI', 'icao_code' => 'EDWJ', 'city' => 'Juist', 'country' => 'DE', 'latitude' => 53.6817, 'longitude' => 7.0583, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 7, 'traffic_level' => 2],
            ['name' => 'Borkum Airport', 'iata_code' => 'BMK', 'icao_code' => 'EDWR', 'city' => 'Borkum', 'country' => 'DE', 'latitude' => 53.5964, 'longitude' => 6.7086, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 3, 'traffic_level' => 2],
            ['name' => 'Helgoland Airport', 'iata_code' => 'HGL', 'icao_code' => 'EDXH', 'city' => 'Helgoland', 'country' => 'DE', 'latitude' => 54.1853, 'longitude' => 7.9156, 'timezone' => 'Europe/Berlin', 'elevation_ft' => 9, 'traffic_level' => 2],

            // France
            ['name' => 'Charles de Gaulle Airport', 'iata_code' => 'CDG', 'icao_code' => 'LFPG', 'city' => 'Paris', 'country' => 'FR', 'latitude' => 49.0097, 'longitude' => 2.5479, 'timezone' => 'Europe/Paris', 'elevation_ft' => 392, 'traffic_level' => 9],
            ['name' => 'Paris Orly Airport', 'iata_code' => 'ORY', 'icao_code' => 'LFPO', 'city' => 'Paris', 'country' => 'FR', 'latitude' => 48.7233, 'longitude' => 2.3794, 'timezone' => 'Europe/Paris', 'elevation_ft' => 291, 'traffic_level' => 8],
            ['name' => 'Nice Côte d\'Azur Airport', 'iata_code' => 'NCE', 'icao_code' => 'LFMN', 'city' => 'Nice', 'country' => 'FR', 'latitude' => 43.6584, 'longitude' => 7.2159, 'timezone' => 'Europe/Paris', 'elevation_ft' => 12, 'traffic_level' => 8],
            ['name' => 'Lyon-Saint Exupéry Airport', 'iata_code' => 'LYS', 'icao_code' => 'LFLL', 'city' => 'Lyon', 'country' => 'FR', 'latitude' => 45.7256, 'longitude' => 5.0811, 'timezone' => 'Europe/Paris', 'elevation_ft' => 821, 'traffic_level' => 7],
            ['name' => 'Marseille Provence Airport', 'iata_code' => 'MRS', 'icao_code' => 'LFML', 'city' => 'Marseille', 'country' => 'FR', 'latitude' => 43.4393, 'longitude' => 5.2214, 'timezone' => 'Europe/Paris', 'elevation_ft' => 74, 'traffic_level' => 7],
            ['name' => 'Toulouse-Blagnac Airport', 'iata_code' => 'TLS', 'icao_code' => 'LFBO', 'city' => 'Toulouse', 'country' => 'FR', 'latitude' => 43.6291, 'longitude' => 1.3638, 'timezone' => 'Europe/Paris', 'elevation_ft' => 499, 'traffic_level' => 7],
            ['name' => 'Paris Beauvais-Tillé Airport', 'iata_code' => 'BVA', 'icao_code' => 'LFOB', 'city' => 'Paris', 'country' => 'FR', 'latitude' => 49.4544, 'longitude' => 2.1128, 'timezone' => 'Europe/Paris', 'elevation_ft' => 359, 'traffic_level' => 6],
            ['name' => 'Bordeaux-Mérignac Airport', 'iata_code' => 'BOD', 'icao_code' => 'LFBD', 'city' => 'Bordeaux', 'country' => 'FR', 'latitude' => 44.8283, 'longitude' => -0.7156, 'timezone' => 'Europe/Paris', 'elevation_ft' => 162, 'traffic_level' => 7],
            ['name' => 'Strasbourg Airport', 'iata_code' => 'SXB', 'icao_code' => 'LFST', 'city' => 'Strasbourg', 'country' => 'FR', 'latitude' => 48.5383, 'longitude' => 7.6283, 'timezone' => 'Europe/Paris', 'elevation_ft' => 505, 'traffic_level' => 6],
            ['name' => 'Nantes Atlantique Airport', 'iata_code' => 'NTE', 'icao_code' => 'LFRS', 'city' => 'Nantes', 'country' => 'FR', 'latitude' => 47.1532, 'longitude' => -1.6106, 'timezone' => 'Europe/Paris', 'elevation_ft' => 90, 'traffic_level' => 6],
            ['name' => 'Lille-Lesquin Airport', 'iata_code' => 'LIL', 'icao_code' => 'LFQQ', 'city' => 'Lille', 'country' => 'FR', 'latitude' => 50.5619, 'longitude' => 3.0895, 'timezone' => 'Europe/Paris', 'elevation_ft' => 157, 'traffic_level' => 6],
            ['name' => 'Montpellier-Méditerranée Airport', 'iata_code' => 'MPL', 'icao_code' => 'LFMT', 'city' => 'Montpellier', 'country' => 'FR', 'latitude' => 43.5762, 'longitude' => 3.9630, 'timezone' => 'Europe/Paris', 'elevation_ft' => 17, 'traffic_level' => 6],
            ['name' => 'Rennes-Saint-Jacques Airport', 'iata_code' => 'RNS', 'icao_code' => 'LFRN', 'city' => 'Rennes', 'country' => 'FR', 'latitude' => 48.0695, 'longitude' => -1.7348, 'timezone' => 'Europe/Paris', 'elevation_ft' => 124, 'traffic_level' => 5],
            ['name' => 'Clermont-Ferrand Auvergne Airport', 'iata_code' => 'CFE', 'icao_code' => 'LFLC', 'city' => 'Clermont-Ferrand', 'country' => 'FR', 'latitude' => 45.7867, 'longitude' => 3.1692, 'timezone' => 'Europe/Paris', 'elevation_ft' => 1090, 'traffic_level' => 5],
            ['name' => 'Brest Bretagne Airport', 'iata_code' => 'BES', 'icao_code' => 'LFRB', 'city' => 'Brest', 'country' => 'FR', 'latitude' => 48.4479, 'longitude' => -4.4186, 'timezone' => 'Europe/Paris', 'elevation_ft' => 325, 'traffic_level' => 5],
            ['name' => 'Caen-Carpiquet Airport', 'iata_code' => 'CFR', 'icao_code' => 'LFRK', 'city' => 'Caen', 'country' => 'FR', 'latitude' => 49.1733, 'longitude' => -0.4600, 'timezone' => 'Europe/Paris', 'elevation_ft' => 256, 'traffic_level' => 4],
            ['name' => 'Tours Val de Loire Airport', 'iata_code' => 'TUF', 'icao_code' => 'LFOT', 'city' => 'Tours', 'country' => 'FR', 'latitude' => 47.4322, 'longitude' => 0.7278, 'timezone' => 'Europe/Paris', 'elevation_ft' => 357, 'traffic_level' => 4],
            ['name' => 'Poitiers-Biard Airport', 'iata_code' => 'PIS', 'icao_code' => 'LFBI', 'city' => 'Poitiers', 'country' => 'FR', 'latitude' => 46.5877, 'longitude' => 0.3069, 'timezone' => 'Europe/Paris', 'elevation_ft' => 423, 'traffic_level' => 4],
            ['name' => 'La Rochelle-Île de Ré Airport', 'iata_code' => 'LRH', 'icao_code' => 'LFBH', 'city' => 'La Rochelle', 'country' => 'FR', 'latitude' => 46.1792, 'longitude' => -1.1953, 'timezone' => 'Europe/Paris', 'elevation_ft' => 74, 'traffic_level' => 4],
            ['name' => 'Limoges-Bellegarde Airport', 'iata_code' => 'LIG', 'icao_code' => 'LFBL', 'city' => 'Limoges', 'country' => 'FR', 'latitude' => 45.8628, 'longitude' => 1.1794, 'timezone' => 'Europe/Paris', 'elevation_ft' => 1329, 'traffic_level' => 4],
            ['name' => 'Périgueux-Bassillac Airport', 'iata_code' => 'PGX', 'icao_code' => 'LFBX', 'city' => 'Périgueux', 'country' => 'FR', 'latitude' => 45.1981, 'longitude' => 0.8156, 'timezone' => 'Europe/Paris', 'elevation_ft' => 325, 'traffic_level' => 3],
            ['name' => 'Brive-Souillac Airport', 'iata_code' => 'BVE', 'icao_code' => 'LFSL', 'city' => 'Brive-la-Gaillarde', 'country' => 'FR', 'latitude' => 45.0397, 'longitude' => 1.4692, 'timezone' => 'Europe/Paris', 'elevation_ft' => 1007, 'traffic_level' => 3],
            ['name' => 'Bergerac Dordogne Périgord Airport', 'iata_code' => 'EGC', 'icao_code' => 'LFBE', 'city' => 'Bergerac', 'country' => 'FR', 'latitude' => 44.8253, 'longitude' => 0.5186, 'timezone' => 'Europe/Paris', 'elevation_ft' => 171, 'traffic_level' => 3],
            ['name' => 'Châteauroux-Centre "Marcel Dassault" Airport', 'iata_code' => 'CHR', 'icao_code' => 'LFLX', 'city' => 'Châteauroux', 'country' => 'FR', 'latitude' => 46.8622, 'longitude' => 1.7311, 'timezone' => 'Europe/Paris', 'elevation_ft' => 529, 'traffic_level' => 3],
            ['name' => 'Angers-Loire Airport', 'iata_code' => 'ANE', 'icao_code' => 'LFJR', 'city' => 'Angers', 'country' => 'FR', 'latitude' => 47.5603, 'longitude' => -0.3122, 'timezone' => 'Europe/Paris', 'elevation_ft' => 194, 'traffic_level' => 4],
            ['name' => 'Le Mans-Arnage Airport', 'iata_code' => 'LME', 'icao_code' => 'LFRM', 'city' => 'Le Mans', 'country' => 'FR', 'latitude' => 47.9486, 'longitude' => 0.2014, 'timezone' => 'Europe/Paris', 'elevation_ft' => 194, 'traffic_level' => 3],
            ['name' => 'Reims-Champagne Airport', 'iata_code' => 'RHE', 'icao_code' => 'LFSR', 'city' => 'Reims', 'country' => 'FR', 'latitude' => 49.3100, 'longitude' => 4.0500, 'timezone' => 'Europe/Paris', 'elevation_ft' => 312, 'traffic_level' => 4],
            ['name' => 'Nancy-Lorraine Airport', 'iata_code' => 'ENC', 'icao_code' => 'LFSN', 'city' => 'Nancy', 'country' => 'FR', 'latitude' => 48.6922, 'longitude' => 6.2306, 'timezone' => 'Europe/Paris', 'elevation_ft' => 751, 'traffic_level' => 4],
            ['name' => 'Metz-Nancy-Lorraine Airport', 'iata_code' => 'ETZ', 'icao_code' => 'LFJL', 'city' => 'Metz', 'country' => 'FR', 'latitude' => 49.0717, 'longitude' => 6.2514, 'timezone' => 'Europe/Paris', 'elevation_ft' => 869, 'traffic_level' => 5],
            ['name' => 'Mulhouse-Habsheim Airport', 'iata_code' => 'MLH', 'icao_code' => 'LFSB', 'city' => 'Mulhouse', 'country' => 'FR', 'latitude' => 47.5897, 'longitude' => 7.5300, 'timezone' => 'Europe/Paris', 'elevation_ft' => 876, 'traffic_level' => 6],
            ['name' => 'Dijon-Bourgogne Airport', 'iata_code' => 'DIJ', 'icao_code' => 'LFSD', 'city' => 'Dijon', 'country' => 'FR', 'latitude' => 47.2689, 'longitude' => 5.0900, 'timezone' => 'Europe/Paris', 'elevation_ft' => 726, 'traffic_level' => 4],
            ['name' => 'Troyes-Barberey Airport', 'iata_code' => 'QYR', 'icao_code' => 'LFQB', 'city' => 'Troyes', 'country' => 'FR', 'latitude' => 48.3225, 'longitude' => 4.0167, 'timezone' => 'Europe/Paris', 'elevation_ft' => 387, 'traffic_level' => 3],
            ['name' => 'Châlons-Vatry Airport', 'iata_code' => 'XCR', 'icao_code' => 'LFOK', 'city' => 'Châlons-en-Champagne', 'country' => 'FR', 'latitude' => 48.7739, 'longitude' => 4.2061, 'timezone' => 'Europe/Paris', 'elevation_ft' => 587, 'traffic_level' => 4],
            ['name' => 'Grenoble Alpes-Isère Airport', 'iata_code' => 'GNB', 'icao_code' => 'LFLS', 'city' => 'Grenoble', 'country' => 'FR', 'latitude' => 45.3628, 'longitude' => 5.3294, 'timezone' => 'Europe/Paris', 'elevation_ft' => 1302, 'traffic_level' => 5],
            ['name' => 'Chambéry-Savoie Airport', 'iata_code' => 'CMF', 'icao_code' => 'LFLB', 'city' => 'Chambéry', 'country' => 'FR', 'latitude' => 45.6381, 'longitude' => 5.8803, 'timezone' => 'Europe/Paris', 'elevation_ft' => 779, 'traffic_level' => 5],
            ['name' => 'Annecy-Haute-Savoie Airport', 'iata_code' => 'NCY', 'icao_code' => 'LFLP', 'city' => 'Annecy', 'country' => 'FR', 'latitude' => 45.9294, 'longitude' => 6.0981, 'timezone' => 'Europe/Paris', 'elevation_ft' => 1518, 'traffic_level' => 4],
            ['name' => 'Toulon-Hyères Airport', 'iata_code' => 'TLN', 'icao_code' => 'LFTH', 'city' => 'Toulon', 'country' => 'FR', 'latitude' => 43.0975, 'longitude' => 6.1461, 'timezone' => 'Europe/Paris', 'elevation_ft' => 7, 'traffic_level' => 5],
            ['name' => 'Avignon-Provence Airport', 'iata_code' => 'AVN', 'icao_code' => 'LFMV', 'city' => 'Avignon', 'country' => 'FR', 'latitude' => 43.9075, 'longitude' => 4.9019, 'timezone' => 'Europe/Paris', 'elevation_ft' => 125, 'traffic_level' => 4],
            ['name' => 'Nîmes-Alès-Camargue-Cévennes Airport', 'iata_code' => 'FNI', 'icao_code' => 'LFTW', 'city' => 'Nîmes', 'country' => 'FR', 'latitude' => 43.7575, 'longitude' => 4.4164, 'timezone' => 'Europe/Paris', 'elevation_ft' => 309, 'traffic_level' => 4],
            ['name' => 'Béziers-Vias Airport', 'iata_code' => 'BZR', 'icao_code' => 'LFMU', 'city' => 'Béziers', 'country' => 'FR', 'latitude' => 43.3236, 'longitude' => 3.3539, 'timezone' => 'Europe/Paris', 'elevation_ft' => 56, 'traffic_level' => 4],
            ['name' => 'Perpignan-Rivesaltes Airport', 'iata_code' => 'PGF', 'icao_code' => 'LFMP', 'city' => 'Perpignan', 'country' => 'FR', 'latitude' => 42.7403, 'longitude' => 2.8706, 'timezone' => 'Europe/Paris', 'elevation_ft' => 144, 'traffic_level' => 5],
            ['name' => 'Carcassonne Airport', 'iata_code' => 'CCF', 'icao_code' => 'LFMK', 'city' => 'Carcassonne', 'country' => 'FR', 'latitude' => 43.2161, 'longitude' => 2.3069, 'timezone' => 'Europe/Paris', 'elevation_ft' => 433, 'traffic_level' => 4],
            ['name' => 'Pau Pyrénées Airport', 'iata_code' => 'PUF', 'icao_code' => 'LFBP', 'city' => 'Pau', 'country' => 'FR', 'latitude' => 43.3800, 'longitude' => -0.4186, 'timezone' => 'Europe/Paris', 'elevation_ft' => 616, 'traffic_level' => 5],
            ['name' => 'Tarbes-Lourdes-Pyrénées Airport', 'iata_code' => 'LDE', 'icao_code' => 'LFBT', 'city' => 'Tarbes', 'country' => 'FR', 'latitude' => 43.1786, 'longitude' => -0.0064, 'timezone' => 'Europe/Paris', 'elevation_ft' => 1260, 'traffic_level' => 5],
            ['name' => 'Biarritz Pays Basque Airport', 'iata_code' => 'BIQ', 'icao_code' => 'LFBZ', 'city' => 'Biarritz', 'country' => 'FR', 'latitude' => 43.4683, 'longitude' => -1.5233, 'timezone' => 'Europe/Paris', 'elevation_ft' => 245, 'traffic_level' => 5],
            ['name' => 'Agen-La Garenne Airport', 'iata_code' => 'AGF', 'icao_code' => 'LFBA', 'city' => 'Agen', 'country' => 'FR', 'latitude' => 44.1747, 'longitude' => 0.5906, 'timezone' => 'Europe/Paris', 'elevation_ft' => 204, 'traffic_level' => 3],
            ['name' => 'Rodez-Marcillac Airport', 'iata_code' => 'RDZ', 'icao_code' => 'LFCR', 'city' => 'Rodez', 'country' => 'FR', 'latitude' => 44.4078, 'longitude' => 2.4828, 'timezone' => 'Europe/Paris', 'elevation_ft' => 1910, 'traffic_level' => 4],
            ['name' => 'Aurillac Airport', 'iata_code' => 'AUR', 'icao_code' => 'LFLW', 'city' => 'Aurillac', 'country' => 'FR', 'latitude' => 44.8914, 'longitude' => 2.4219, 'timezone' => 'Europe/Paris', 'elevation_ft' => 2096, 'traffic_level' => 3],
            ['name' => 'Le Puy-Loudes Airport', 'iata_code' => 'LPY', 'icao_code' => 'LFHP', 'city' => 'Le Puy-en-Velay', 'country' => 'FR', 'latitude' => 45.0806, 'longitude' => 3.7628, 'timezone' => 'Europe/Paris', 'elevation_ft' => 2713, 'traffic_level' => 3],
            ['name' => 'Saint-Étienne-Bouthéon Airport', 'iata_code' => 'EBU', 'icao_code' => 'LFMH', 'city' => 'Saint-Étienne', 'country' => 'FR', 'latitude' => 45.5406, 'longitude' => 4.2961, 'timezone' => 'Europe/Paris', 'elevation_ft' => 1325, 'traffic_level' => 4],
            ['name' => 'Valence-Chabeuil Airport', 'iata_code' => 'VAF', 'icao_code' => 'LFLU', 'city' => 'Valence', 'country' => 'FR', 'latitude' => 44.9214, 'longitude' => 4.9700, 'timezone' => 'Europe/Paris', 'elevation_ft' => 525, 'traffic_level' => 3],
            ['name' => 'Corse-Sud Airport', 'iata_code' => 'FSC', 'icao_code' => 'LFKF', 'city' => 'Figari', 'country' => 'FR', 'latitude' => 41.5006, 'longitude' => 9.0978, 'timezone' => 'Europe/Paris', 'elevation_ft' => 79, 'traffic_level' => 5],
            ['name' => 'Ajaccio Napoleon Bonaparte Airport', 'iata_code' => 'AJA', 'icao_code' => 'LFKJ', 'city' => 'Ajaccio', 'country' => 'FR', 'latitude' => 41.9236, 'longitude' => 8.8028, 'timezone' => 'Europe/Paris', 'elevation_ft' => 18, 'traffic_level' => 6],
            ['name' => 'Bastia-Poretta Airport', 'iata_code' => 'BIA', 'icao_code' => 'LFKB', 'city' => 'Bastia', 'country' => 'FR', 'latitude' => 42.5525, 'longitude' => 9.4836, 'timezone' => 'Europe/Paris', 'elevation_ft' => 26, 'traffic_level' => 6],
            ['name' => 'Calvi-Sainte-Catherine Airport', 'iata_code' => 'CLY', 'icao_code' => 'LFKC', 'city' => 'Calvi', 'country' => 'FR', 'latitude' => 42.5244, 'longitude' => 8.7928, 'timezone' => 'Europe/Paris', 'elevation_ft' => 209, 'traffic_level' => 4],

            // Spain
            ['name' => 'Madrid-Barajas Airport', 'iata_code' => 'MAD', 'icao_code' => 'LEMD', 'city' => 'Madrid', 'country' => 'ES', 'latitude' => 40.4719, 'longitude' => -3.5626, 'timezone' => 'Europe/Madrid', 'elevation_ft' => 2001, 'traffic_level' => 9],
            ['name' => 'Barcelona-El Prat Airport', 'iata_code' => 'BCN', 'icao_code' => 'LEBL', 'city' => 'Barcelona', 'country' => 'ES', 'latitude' => 41.2971, 'longitude' => 2.0833, 'timezone' => 'Europe/Madrid', 'elevation_ft' => 12, 'traffic_level' => 9],
            ['name' => 'Málaga-Costa del Sol Airport', 'iata_code' => 'AGP', 'icao_code' => 'LEMG', 'city' => 'Málaga', 'country' => 'ES', 'latitude' => 36.6749, 'longitude' => -4.4991, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 8],
            ['name' => 'Palma de Mallorca Airport', 'iata_code' => 'PMI', 'icao_code' => 'LEPA', 'city' => 'Palma', 'country' => 'ES', 'latitude' => 39.5517, 'longitude' => 2.7388, 'timezone' => 'Europe/Madrid', 'elevation_ft' => 27, 'traffic_level' => 8],
            ['name' => 'Alicante-Elche Airport', 'iata_code' => 'ALC', 'icao_code' => 'LEAL', 'city' => 'Alicante', 'country' => 'ES', 'latitude' => 38.2822, 'longitude' => -0.5582, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 8],
            ['name' => 'Valencia Airport', 'iata_code' => 'VLC', 'icao_code' => 'LEVC', 'city' => 'Valencia', 'country' => 'ES', 'latitude' => 39.4893, 'longitude' => -0.4816, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 7],
            ['name' => 'Seville Airport', 'iata_code' => 'SVQ', 'icao_code' => 'LEZL', 'city' => 'Seville', 'country' => 'ES', 'latitude' => 37.4180, 'longitude' => -5.8931, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 7],
            ['name' => 'Bilbao Airport', 'iata_code' => 'BIO', 'icao_code' => 'LEBB', 'city' => 'Bilbao', 'country' => 'ES', 'latitude' => 43.3011, 'longitude' => -2.9106, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 7],
            ['name' => 'Ibiza Airport', 'iata_code' => 'IBZ', 'icao_code' => 'LEIB', 'city' => 'Ibiza', 'country' => 'ES', 'latitude' => 38.8729, 'longitude' => 1.3731, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 7],
            ['name' => 'Menorca Airport', 'iata_code' => 'MAH', 'icao_code' => 'LEMH', 'city' => 'Mahón', 'country' => 'ES', 'latitude' => 39.8626, 'longitude' => 4.2186, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 6],
            ['name' => 'Santiago de Compostela Airport', 'iata_code' => 'SCQ', 'icao_code' => 'LEST', 'city' => 'Santiago de Compostela', 'country' => 'ES', 'latitude' => 42.8963, 'longitude' => -8.4151, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 6],
            ['name' => 'A Coruña Airport', 'iata_code' => 'LCG', 'icao_code' => 'LECO', 'city' => 'A Coruña', 'country' => 'ES', 'latitude' => 43.3021, 'longitude' => -8.3773, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'Asturias Airport', 'iata_code' => 'OVD', 'icao_code' => 'LEAS', 'city' => 'Oviedo', 'country' => 'ES', 'latitude' => 43.5636, 'longitude' => -6.0346, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'Santander Airport', 'iata_code' => 'SDR', 'icao_code' => 'LEXJ', 'city' => 'Santander', 'country' => 'ES', 'latitude' => 43.4271, 'longitude' => -3.8200, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'Jerez Airport', 'iata_code' => 'XRY', 'icao_code' => 'LEJR', 'city' => 'Jerez de la Frontera', 'country' => 'ES', 'latitude' => 36.7446, 'longitude' => -6.0601, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'Reus Airport', 'iata_code' => 'REU', 'icao_code' => 'LERS', 'city' => 'Reus', 'country' => 'ES', 'latitude' => 41.1474, 'longitude' => 1.1672, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'Girona-Costa Brava Airport', 'iata_code' => 'GRO', 'icao_code' => 'LEGE', 'city' => 'Girona', 'country' => 'ES', 'latitude' => 41.9009, 'longitude' => 2.7606, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 6],
            ['name' => 'Almería Airport', 'iata_code' => 'LEI', 'icao_code' => 'LEAM', 'city' => 'Almería', 'country' => 'ES', 'latitude' => 36.8439, 'longitude' => -2.3701, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'Región de Murcia International Airport', 'iata_code' => 'RMU', 'icao_code' => 'LEMI', 'city' => 'Murcia', 'country' => 'ES', 'latitude' => 37.8030, 'longitude' => -1.1250, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'Vigo-Peinador Airport', 'iata_code' => 'VGO', 'icao_code' => 'LEVX', 'city' => 'Vigo', 'country' => 'ES', 'latitude' => 42.2318, 'longitude' => -8.6268, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'Pamplona Airport', 'iata_code' => 'PNA', 'icao_code' => 'LEPP', 'city' => 'Pamplona', 'country' => 'ES', 'latitude' => 42.7700, 'longitude' => -1.6463, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 4],
            ['name' => 'Zaragoza Airport', 'iata_code' => 'ZAZ', 'icao_code' => 'LEZG', 'city' => 'Zaragoza', 'country' => 'ES', 'latitude' => 41.6662, 'longitude' => -1.0415, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 6],
            ['name' => 'Vitoria Airport', 'iata_code' => 'VIT', 'icao_code' => 'LEVT', 'city' => 'Vitoria-Gasteiz', 'country' => 'ES', 'latitude' => 42.8828, 'longitude' => -2.7245, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 4],
            ['name' => 'Badajoz Airport', 'iata_code' => 'BJZ', 'icao_code' => 'LEBZ', 'city' => 'Badajoz', 'country' => 'ES', 'latitude' => 38.8913, 'longitude' => -6.8213, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'León Airport', 'iata_code' => 'LEN', 'icao_code' => 'LELN', 'city' => 'León', 'country' => 'ES', 'latitude' => 42.5890, 'longitude' => -5.6556, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'Salamanca Airport', 'iata_code' => 'SLM', 'icao_code' => 'LESA', 'city' => 'Salamanca', 'country' => 'ES', 'latitude' => 40.9521, 'longitude' => -5.5019, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'Logroño-Agoncillo Airport', 'iata_code' => 'RJL', 'icao_code' => 'LERJ', 'city' => 'Logroño', 'country' => 'ES', 'latitude' => 42.4600, 'longitude' => -2.3200, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'Burgos Airport', 'iata_code' => 'RGS', 'icao_code' => 'LEBG', 'city' => 'Burgos', 'country' => 'ES', 'latitude' => 42.3576, 'longitude' => -3.6208, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'Huesca-Pirineos Airport', 'iata_code' => 'HSK', 'icao_code' => 'LEHC', 'city' => 'Huesca', 'country' => 'ES', 'latitude' => 42.0761, 'longitude' => -0.3167, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 2],
            ['name' => 'Lleida-Alguaire Airport', 'iata_code' => 'ILD', 'icao_code' => 'LEDA', 'city' => 'Lleida', 'country' => 'ES', 'latitude' => 41.7282, 'longitude' => 0.5350, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'Castellón-Costa Azahar Airport', 'iata_code' => 'CDT', 'icao_code' => 'LECH', 'city' => 'Castellón de la Plana', 'country' => 'ES', 'latitude' => 40.2139, 'longitude' => 0.0733, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'Federico García Lorca Granada-Jaén Airport', 'iata_code' => 'GRX', 'icao_code' => 'LEGR', 'city' => 'Granada', 'country' => 'ES', 'latitude' => 37.1887, 'longitude' => -3.7774, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'San Sebastián Airport', 'iata_code' => 'EAS', 'icao_code' => 'LESO', 'city' => 'San Sebastián', 'country' => 'ES', 'latitude' => 43.3565, 'longitude' => -1.7906, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 4],
            ['name' => 'Valladolid Airport', 'iata_code' => 'VLL', 'icao_code' => 'LEVD', 'city' => 'Valladolid', 'country' => 'ES', 'latitude' => 41.7061, 'longitude' => -4.8519, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 4],
            ['name' => 'Córdoba Airport', 'iata_code' => 'ODB', 'icao_code' => 'LEBA', 'city' => 'Córdoba', 'country' => 'ES', 'latitude' => 37.8420, 'longitude' => -4.8489, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 2],
            ['name' => 'Albacete Airport', 'iata_code' => 'ABC', 'icao_code' => 'LEAB', 'city' => 'Albacete', 'country' => 'ES', 'latitude' => 38.9485, 'longitude' => -1.8635, 'timezone' => 'Europe/Madrid', 'elevation_ft' => null, 'traffic_level' => 2],
            ['name' => 'Gran Canaria Airport', 'iata_code' => 'LPA', 'icao_code' => 'GCLP', 'city' => 'Las Palmas de Gran Canaria', 'country' => 'ES', 'latitude' => 27.9319, 'longitude' => -15.3866, 'timezone' => 'Atlantic/Canary', 'elevation_ft' => null, 'traffic_level' => 8],
            ['name' => 'Tenerife South Airport', 'iata_code' => 'TFS', 'icao_code' => 'GCTS', 'city' => 'Tenerife', 'country' => 'ES', 'latitude' => 28.0445, 'longitude' => -16.5725, 'timezone' => 'Atlantic/Canary', 'elevation_ft' => null, 'traffic_level' => 8],
            ['name' => 'Tenerife North-Ciudad de La Laguna Airport', 'iata_code' => 'TFN', 'icao_code' => 'GCXO', 'city' => 'Tenerife', 'country' => 'ES', 'latitude' => 28.4827, 'longitude' => -16.3415, 'timezone' => 'Atlantic/Canary', 'elevation_ft' => null, 'traffic_level' => 7],
            ['name' => 'Lanzarote Airport', 'iata_code' => 'ACE', 'icao_code' => 'GCRR', 'city' => 'Arrecife', 'country' => 'ES', 'latitude' => 28.9480, 'longitude' => -13.6052, 'timezone' => 'Atlantic/Canary', 'elevation_ft' => null, 'traffic_level' => 7],
            ['name' => 'Fuerteventura Airport', 'iata_code' => 'FUE', 'icao_code' => 'GCFV', 'city' => 'Puerto del Rosario', 'country' => 'ES', 'latitude' => 28.4527, 'longitude' => -13.8638, 'timezone' => 'Atlantic/Canary', 'elevation_ft' => null, 'traffic_level' => 7],
            ['name' => 'La Palma Airport', 'iata_code' => 'SPC', 'icao_code' => 'GCLA', 'city' => 'Santa Cruz de La Palma', 'country' => 'ES', 'latitude' => 28.6265, 'longitude' => -17.7556, 'timezone' => 'Atlantic/Canary', 'elevation_ft' => null, 'traffic_level' => 5],
            ['name' => 'La Gomera Airport', 'iata_code' => 'GMZ', 'icao_code' => 'GCGM', 'city' => 'La Gomera', 'country' => 'ES', 'latitude' => 28.0296, 'longitude' => -17.2146, 'timezone' => 'Atlantic/Canary', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'El Hierro Airport', 'iata_code' => 'VDE', 'icao_code' => 'GCHI', 'city' => 'El Hierro', 'country' => 'ES', 'latitude' => 27.8148, 'longitude' => -17.8871, 'timezone' => 'Atlantic/Canary', 'elevation_ft' => null, 'traffic_level' => 3],
            ['name' => 'Melilla Airport', 'iata_code' => 'MLN', 'icao_code' => 'GEML', 'city' => 'Melilla', 'country' => 'ES', 'latitude' => 35.2798, 'longitude' => -2.9563, 'timezone' => 'Africa/Ceuta', 'elevation_ft' => null, 'traffic_level' => 4],

            // Italy
            ['name' => 'Leonardo da Vinci-Fiumicino Airport', 'iata_code' => 'FCO', 'icao_code' => 'LIRF', 'city' => 'Rome', 'country' => 'IT', 'latitude' => 41.8003, 'longitude' => 12.2389, 'timezone' => 'Europe/Rome', 'elevation_ft' => 13],
            ['name' => 'Milan Malpensa Airport', 'iata_code' => 'MXP', 'icao_code' => 'LIMC', 'city' => 'Milan', 'country' => 'IT', 'latitude' => 45.6306, 'longitude' => 8.7281, 'timezone' => 'Europe/Rome', 'elevation_ft' => 768],
            ['name' => 'Venice Marco Polo Airport', 'iata_code' => 'VCE', 'icao_code' => 'LIPZ', 'city' => 'Venice', 'country' => 'IT', 'latitude' => 45.5053, 'longitude' => 12.3519, 'timezone' => 'Europe/Rome', 'elevation_ft' => 7],

            // Japan
            ['name' => 'Tokyo Haneda Airport', 'iata_code' => 'HND', 'icao_code' => 'RJTT', 'city' => 'Tokyo', 'country' => 'JP', 'latitude' => 35.5494, 'longitude' => 139.7798, 'timezone' => 'Asia/Tokyo', 'elevation_ft' => 21],
            ['name' => 'Narita International Airport', 'iata_code' => 'NRT', 'icao_code' => 'RJAA', 'city' => 'Tokyo', 'country' => 'JP', 'latitude' => 35.7647, 'longitude' => 140.3864, 'timezone' => 'Asia/Tokyo', 'elevation_ft' => 135],
            ['name' => 'Kansai International Airport', 'iata_code' => 'KIX', 'icao_code' => 'RJBB', 'city' => 'Osaka', 'country' => 'JP', 'latitude' => 34.4347, 'longitude' => 135.2440, 'timezone' => 'Asia/Tokyo', 'elevation_ft' => 26],
            ['name' => 'Chubu Centrair International Airport', 'iata_code' => 'NGO', 'icao_code' => 'RJGG', 'city' => 'Nagoya', 'country' => 'JP', 'latitude' => 34.8584, 'longitude' => 136.8049, 'timezone' => 'Asia/Tokyo', 'elevation_ft' => 15],

            // Australia
            ['name' => 'Sydney Kingsford Smith Airport', 'iata_code' => 'SYD', 'icao_code' => 'YSSY', 'city' => 'Sydney', 'country' => 'AU', 'latitude' => -33.9399, 'longitude' => 151.1753, 'timezone' => 'Australia/Sydney', 'elevation_ft' => 21],
            ['name' => 'Melbourne Airport', 'iata_code' => 'MEL', 'icao_code' => 'YMML', 'city' => 'Melbourne', 'country' => 'AU', 'latitude' => -37.6690, 'longitude' => 144.8410, 'timezone' => 'Australia/Melbourne', 'elevation_ft' => 434],
            ['name' => 'Brisbane Airport', 'iata_code' => 'BNE', 'icao_code' => 'YBBN', 'city' => 'Brisbane', 'country' => 'AU', 'latitude' => -27.3842, 'longitude' => 153.1175, 'timezone' => 'Australia/Brisbane', 'elevation_ft' => 13],
            ['name' => 'Perth Airport', 'iata_code' => 'PER', 'icao_code' => 'YPPH', 'city' => 'Perth', 'country' => 'AU', 'latitude' => -31.9403, 'longitude' => 115.9669, 'timezone' => 'Australia/Perth', 'elevation_ft' => 67],

            // Canada
            ['name' => 'Toronto Pearson International Airport', 'iata_code' => 'YYZ', 'icao_code' => 'CYYZ', 'city' => 'Toronto', 'country' => 'CA', 'latitude' => 43.6777, 'longitude' => -79.6248, 'timezone' => 'America/Toronto', 'elevation_ft' => 569],
            ['name' => 'Vancouver International Airport', 'iata_code' => 'YVR', 'icao_code' => 'CYVR', 'city' => 'Vancouver', 'country' => 'CA', 'latitude' => 49.1939, 'longitude' => -123.1844, 'timezone' => 'America/Vancouver', 'elevation_ft' => 14],
            ['name' => 'Montreal-Pierre Elliott Trudeau International Airport', 'iata_code' => 'YUL', 'icao_code' => 'CYUL', 'city' => 'Montreal', 'country' => 'CA', 'latitude' => 45.4706, 'longitude' => -73.7408, 'timezone' => 'America/Toronto', 'elevation_ft' => 118],
            ['name' => 'Calgary International Airport', 'iata_code' => 'YYC', 'icao_code' => 'CYYC', 'city' => 'Calgary', 'country' => 'CA', 'latitude' => 51.1315, 'longitude' => -114.0192, 'timezone' => 'America/Edmonton', 'elevation_ft' => 3557],

            // Netherlands
            ['name' => 'Amsterdam Airport Schiphol', 'iata_code' => 'AMS', 'icao_code' => 'EHAM', 'city' => 'Amsterdam', 'country' => 'NL', 'latitude' => 52.3105, 'longitude' => 4.7683, 'timezone' => 'Europe/Amsterdam', 'elevation_ft' => -11],
            ['name' => 'Eindhoven Airport', 'iata_code' => 'EIN', 'icao_code' => 'EHEH', 'city' => 'Eindhoven', 'country' => 'NL', 'latitude' => 51.4501, 'longitude' => 5.3745, 'timezone' => 'Europe/Amsterdam', 'elevation_ft' => 74, 'traffic_level' => 6],
            ['name' => 'Rotterdam The Hague Airport', 'iata_code' => 'RTM', 'icao_code' => 'EHRD', 'city' => 'Rotterdam', 'country' => 'NL', 'latitude' => 51.9569, 'longitude' => 4.4372, 'timezone' => 'Europe/Amsterdam', 'elevation_ft' => 14, 'traffic_level' => 6],
            ['name' => 'Maastricht Aachen Airport', 'iata_code' => 'MST', 'icao_code' => 'EHBK', 'city' => 'Maastricht', 'country' => 'NL', 'latitude' => 50.9117, 'longitude' => 5.7701, 'timezone' => 'Europe/Amsterdam', 'elevation_ft' => 375, 'traffic_level' => 4],

            // Switzerland
            ['name' => 'Zurich Airport', 'iata_code' => 'ZUR', 'icao_code' => 'LSZH', 'city' => 'Zurich', 'country' => 'CH', 'latitude' => 47.4647, 'longitude' => 8.5492, 'timezone' => 'Europe/Zurich', 'elevation_ft' => 1416, 'traffic_level' => 6],
            ['name' => 'Geneva Airport', 'iata_code' => 'GVA', 'icao_code' => 'LSGG', 'city' => 'Geneva', 'country' => 'CH', 'latitude' => 46.2381, 'longitude' => 6.1089, 'timezone' => 'Europe/Zurich', 'elevation_ft' => 1411, 'traffic_level' => 6],

            // Singapore
            ['name' => 'Singapore Changi Airport', 'iata_code' => 'SIN', 'icao_code' => 'WSSS', 'city' => 'Singapore', 'country' => 'SG', 'latitude' => 1.3644, 'longitude' => 103.9915, 'timezone' => 'Asia/Singapore', 'elevation_ft' => 22],

            // UAE
            ['name' => 'Dubai International Airport', 'iata_code' => 'DXB', 'icao_code' => 'OMDB', 'city' => 'Dubai', 'country' => 'AE', 'latitude' => 25.2532, 'longitude' => 55.3657, 'timezone' => 'Asia/Dubai', 'elevation_ft' => 62],
            ['name' => 'Abu Dhabi International Airport', 'iata_code' => 'AUH', 'icao_code' => 'OMAA', 'city' => 'Abu Dhabi', 'country' => 'AE', 'latitude' => 24.4330, 'longitude' => 54.6511, 'timezone' => 'Asia/Dubai', 'elevation_ft' => 88],

            // China
            ['name' => 'Beijing Capital International Airport', 'iata_code' => 'PEK', 'icao_code' => 'ZBAA', 'city' => 'Beijing', 'country' => 'CN', 'latitude' => 40.0801, 'longitude' => 116.5846, 'timezone' => 'Asia/Shanghai', 'elevation_ft' => 116],
            ['name' => 'Shanghai Pudong International Airport', 'iata_code' => 'PVG', 'icao_code' => 'ZSPD', 'city' => 'Shanghai', 'country' => 'CN', 'latitude' => 31.1443, 'longitude' => 121.8083, 'timezone' => 'Asia/Shanghai', 'elevation_ft' => 13],
            ['name' => 'Guangzhou Baiyun International Airport', 'iata_code' => 'CAN', 'icao_code' => 'ZGGG', 'city' => 'Guangzhou', 'country' => 'CN', 'latitude' => 23.3924, 'longitude' => 113.2988, 'timezone' => 'Asia/Shanghai', 'elevation_ft' => 50],

            // South Korea
            ['name' => 'Seoul Incheon International Airport', 'iata_code' => 'ICN', 'icao_code' => 'RKSI', 'city' => 'Seoul', 'country' => 'KR', 'latitude' => 37.4602, 'longitude' => 126.4407, 'timezone' => 'Asia/Seoul', 'elevation_ft' => 23],
            ['name' => 'Seoul Gimpo Airport', 'iata_code' => 'GMP', 'icao_code' => 'RKSS', 'city' => 'Seoul', 'country' => 'KR', 'latitude' => 37.5583, 'longitude' => 126.7906, 'timezone' => 'Asia/Seoul', 'elevation_ft' => 58],

            // Hong Kong
            ['name' => 'Hong Kong International Airport', 'iata_code' => 'HKG', 'icao_code' => 'VHHH', 'city' => 'Hong Kong', 'country' => 'HK', 'latitude' => 22.3080, 'longitude' => 113.9185, 'timezone' => 'Asia/Hong_Kong', 'elevation_ft' => 28],

            // Thailand
            ['name' => 'Suvarnabhumi Airport', 'iata_code' => 'BKK', 'icao_code' => 'VTBS', 'city' => 'Bangkok', 'country' => 'TH', 'latitude' => 13.6900, 'longitude' => 100.7501, 'timezone' => 'Asia/Bangkok', 'elevation_ft' => 5],

            // Malaysia
            ['name' => 'Kuala Lumpur International Airport', 'iata_code' => 'KUL', 'icao_code' => 'WMKK', 'city' => 'Kuala Lumpur', 'country' => 'MY', 'latitude' => 2.7456, 'longitude' => 101.7072, 'timezone' => 'Asia/Kuala_Lumpur', 'elevation_ft' => 69],

            // India
            ['name' => 'Indira Gandhi International Airport', 'iata_code' => 'DEL', 'icao_code' => 'VIDP', 'city' => 'New Delhi', 'country' => 'IN', 'latitude' => 28.5562, 'longitude' => 77.1000, 'timezone' => 'Asia/Kolkata', 'elevation_ft' => 777],
            ['name' => 'Chhatrapati Shivaji Maharaj International Airport', 'iata_code' => 'BOM', 'icao_code' => 'VABB', 'city' => 'Mumbai', 'country' => 'IN', 'latitude' => 19.0896, 'longitude' => 72.8656, 'timezone' => 'Asia/Kolkata', 'elevation_ft' => 39],

            // Brazil
            ['name' => 'São Paulo-Guarulhos International Airport', 'iata_code' => 'GRU', 'icao_code' => 'SBGR', 'city' => 'São Paulo', 'country' => 'BR', 'latitude' => -23.4356, 'longitude' => -46.4731, 'timezone' => 'America/Sao_Paulo', 'elevation_ft' => 2459],
            ['name' => 'Rio de Janeiro-Galeão International Airport', 'iata_code' => 'GIG', 'icao_code' => 'SBGL', 'city' => 'Rio de Janeiro', 'country' => 'BR', 'latitude' => -22.8099, 'longitude' => -43.2506, 'timezone' => 'America/Sao_Paulo', 'elevation_ft' => 28],

            // Turkey
            ['name' => 'Istanbul Airport', 'iata_code' => 'IST', 'icao_code' => 'LTFM', 'city' => 'Istanbul', 'country' => 'TR', 'latitude' => 41.2619, 'longitude' => 28.7279, 'timezone' => 'Europe/Istanbul', 'elevation_ft' => 325],

            // Russia
            ['name' => 'Moscow Domodedovo Airport', 'iata_code' => 'DME', 'icao_code' => 'UUDD', 'city' => 'Moscow', 'country' => 'RU', 'latitude' => 55.4088, 'longitude' => 37.9062, 'timezone' => 'Europe/Moscow', 'elevation_ft' => 588],
            ['name' => 'Moscow Sheremetyevo Airport', 'iata_code' => 'SVO', 'icao_code' => 'UUEE', 'city' => 'Moscow', 'country' => 'RU', 'latitude' => 55.9728, 'longitude' => 37.4147, 'timezone' => 'Europe/Moscow', 'elevation_ft' => 630],

            // Norway
            ['name' => 'Oslo Gardermoen Airport', 'iata_code' => 'OSL', 'icao_code' => 'ENGM', 'city' => 'Oslo', 'country' => 'NO', 'latitude' => 60.1939, 'longitude' => 11.1004, 'timezone' => 'Europe/Oslo', 'elevation_ft' => 681],

            // Sweden
            ['name' => 'Stockholm Arlanda Airport', 'iata_code' => 'ARN', 'icao_code' => 'ESSA', 'city' => 'Stockholm', 'country' => 'SE', 'latitude' => 59.6519, 'longitude' => 17.9186, 'timezone' => 'Europe/Stockholm', 'elevation_ft' => 137],

            // Denmark
            ['name' => 'Copenhagen Airport', 'iata_code' => 'CPH', 'icao_code' => 'EKCH', 'city' => 'Copenhagen', 'country' => 'DK', 'latitude' => 55.6181, 'longitude' => 12.6561, 'timezone' => 'Europe/Copenhagen', 'elevation_ft' => 17],

            // Ireland
            ['name' => 'Dublin Airport', 'iata_code' => 'DUB', 'icao_code' => 'EIDW', 'city' => 'Dublin', 'country' => 'IE', 'latitude' => 53.4213, 'longitude' => -6.2701, 'timezone' => 'Europe/Dublin', 'elevation_ft' => 242],

            // Austria
            ['name' => 'Vienna International Airport', 'iata_code' => 'VIE', 'icao_code' => 'LOWW', 'city' => 'Vienna', 'country' => 'AT', 'latitude' => 48.1103, 'longitude' => 16.5697, 'timezone' => 'Europe/Vienna', 'elevation_ft' => 600],
        ];

        foreach ($airports as $airportData) {
            $country = Country::where('iso_code', $airportData['country'])->first();

            if ($country) {
                Airport::updateOrCreate(
                    ['iata_code' => $airportData['iata_code']],
                    [
                        'name' => $airportData['name'],
                        'icao_code' => $airportData['icao_code'],
                        'city' => $airportData['city'],
                        'country_id' => $country->id,
                        'latitude' => $airportData['latitude'],
                        'longitude' => $airportData['longitude'],
                        'timezone' => $airportData['timezone'],
                        'elevation_ft' => $airportData['elevation_ft'],
                        'traffic_level' => $airportData['traffic_level'] ?? null,
                    ]
                );
            }
        }
    }
}
