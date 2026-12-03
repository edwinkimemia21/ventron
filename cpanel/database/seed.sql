-- Ventron starter content (import AFTER schema.sql)
-- Safe to run once. IDs are stable strings.
SET NAMES utf8mb4;

INSERT INTO services (id,name,slug,tagline,description,content,icon,featured,`order`,published) VALUES
('svcmech001','Mechanical Engineering','mechanical-engineering','Design, sizing & documentation for reliable mechanical systems.','Mechanical design, equipment layouts, piping systems, equipment sizing, CAD drawings and technical calculations for industrial facilities.','Ventron delivers mechanical engineering from concept to commissioning: equipment layouts, piping design, equipment sizing, mechanical calculations, CAD modelling and full engineering documentation.','Cog',1,1,1),
('svcoilgas01','Oil & Gas Engineering','oil-gas-engineering','Petroleum, LPG & storage terminal engineering.','Engineering for petroleum facilities, LPG systems, storage terminals, tank farms, loading facilities, process piping and utilities.','We engineer petroleum handling, LPG storage and loading, tank farms, process piping, pump systems and utility networks with a focus on safety and lifecycle performance.','Flame',1,2,1),
('svcfire001','Fire Protection Engineering','fire-protection-engineering','Firewater networks, pumps & hydraulic analysis.','Firewater systems, fire pumps, hydrants, monitors, foam and deluge systems, hydraulic calculations and maximum water demand analysis.','Our fire protection practice covers firewater storage, pump skids, ring mains, hydrants, monitors, foam and deluge systems plus full hydraulic modelling, system curves, NPSH verification and demand assessment.','Droplets',1,3,1),
('svcpipe001','Process & Piping Engineering','process-piping-engineering','P&IDs, layouts, hydraulics & pipe sizing.','Piping layouts, P&IDs, pipe sizing, pressure loss calculations, pump selection and routing studies.','Process and piping engineering including P&IDs, general arrangements, pipe sizing, pressure loss and velocity checks, pump selection, piping specifications and equipment connections.','GitBranch',1,4,1),
('svccons001','Engineering Consultancy','engineering-consultancy','Feasibility, audits & technical advisory.','Feasibility studies, site surveys, technical audits, engineering studies, design reviews and system optimisation.','Independent engineering consultancy: feasibility studies, site surveys, technical audits, engineering reports, design reviews and optimisation of existing systems.','ClipboardCheck',0,5,1),
('svcproc001','Procurement','procurement','Verified pumps, valves & fire equipment sourcing.','Sourcing of pumps, valves, fire protection equipment, mechanical components and specialised industrial systems.','We source and verify industrial equipment — firewater pumps, process pumps, valves, piping materials, fire equipment and package systems — with documentation control and QA.','Package',0,6,1),
('svcpm0001','Project Management','project-management','Planning, supervision & commissioning support.','Project planning, scheduling, coordination, site supervision, contractor management, progress reporting, installation oversight and commissioning support.','Construction management and project delivery: planning, scheduling, coordination, site supervision, contractor management, installation oversight and commissioning support.','HardHat',0,7,1),
('svcqaqc001','QA / QC','qa-qc','Inspection, testing & technical compliance.','Inspections, testing, material verification, documentation review, installation checks and commissioning checks.','QA/QC services covering design review, material verification, installation inspection, testing, documentation control and technical compliance verification.','ShieldCheck',0,8,1)
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO industries (id,name,slug,description,`order`) VALUES
('ind_oilgas','Oil & Gas','oil-gas','Engineering for petroleum storage, handling and distribution facilities including terminals, piping and utilities.',1),
('ind_lpg','LPG','lpg','LPG storage, filling, piping and safety systems engineered for reliability and safe operation.',2),
('ind_energy','Energy','energy','Mechanical and utility systems supporting power generation and energy infrastructure.',3),
('ind_mfg','Manufacturing','manufacturing','Process utilities, compressed air, steam, piping and equipment support for manufacturing plants.',4),
('ind_petstor','Petroleum Storage','petroleum-storage','Tank farms, loading racks, fire protection and transfer systems for depots and terminals.',5),
('ind_comminfra','Commercial Infrastructure','commercial-infrastructure','Fire protection, plumbing-adjacent mechanical and pumping systems for commercial developments.',6),
('ind_util','Utilities','utilities','Water, booster, transfer and firewater pumping systems for utilities and campuses.',7),
('ind_indproc','Industrial Processing','industrial-processing','Process piping, equipment integration and plant utilities for processing facilities.',8)
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Local photography (public_html root) for services + industries.
UPDATE services SET image='/mechanical.jpg' WHERE slug='mechanical-engineering';
UPDATE services SET image='/oil.jpg' WHERE slug='oil-gas-engineering';
UPDATE services SET image='/fire.jpg' WHERE slug='fire-protection-engineering';
UPDATE services SET image='/petrol-storage.jpg' WHERE slug='process-piping-engineering';
UPDATE services SET image='/industrial.jpg' WHERE slug='engineering-consultancy';
UPDATE services SET image='/procurement.jpg' WHERE slug='procurement';
UPDATE services SET image='/commercial.jpg' WHERE slug='project-management';
UPDATE services SET image='/utilities.jpg' WHERE slug='qa-qc';
UPDATE industries SET image='/oil.jpg' WHERE slug='oil-gas';
UPDATE industries SET image='/lpg.jpg' WHERE slug='lpg';
UPDATE industries SET image='/hero.png' WHERE slug='energy';
UPDATE industries SET image='/industrial.jpg' WHERE slug='manufacturing';
UPDATE industries SET image='/petrol-storage.jpg' WHERE slug='petroleum-storage';
UPDATE industries SET image='/commercial.jpg' WHERE slug='commercial-infrastructure';
UPDATE industries SET image='/utilities.jpg' WHERE slug='utilities';
UPDATE industries SET image='/mechanical.jpg' WHERE slug='industrial-processing';

INSERT INTO article_categories (id,name,slug) VALUES
('cat_oilgas','Oil & Gas','oil-gas'),('cat_fire','Fire Protection','fire-protection'),
('cat_eng','Engineering','engineering'),('cat_lpg','LPG','lpg'),
('cat_energy','Energy','energy'),('cat_safety','Safety','safety')
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO equipment_categories (id,name,slug,description,`order`) VALUES
('eqc_pumps','Pumps','pumps','Firewater, process, transfer and booster pumps with sizing support.',1),
('eqc_fire','Fire Protection Equipment','fire-protection-equipment','Hydrants, monitors, foam equipment, valves and hose systems.',2),
('eqc_mech','Mechanical Equipment','mechanical-equipment','Valves, piping components, tanks and mechanical accessories.',3),
('eqc_lpg','LPG Equipment','lpg-equipment','LPG facility components including vessels and safety devices.',4)
ON DUPLICATE KEY UPDATE name=VALUES(name);

INSERT INTO equipment (id,name,slug,description,category_id,published) VALUES
('eq_diesel_fp','Diesel Fire Pump Set','diesel-fire-pump-set','Diesel-driven fire pump packages with controller, sized to hydraulic demand.','eqc_pumps',1),
('eq_elec_fp','Electric Fire Pump Set','electric-fire-pump-set','Electric fire pump packages for duty/standby configurations.','eqc_pumps',1),
('eq_jockey','Jockey Pump Package','jockey-pump-package','Pressure maintenance pump packages for firewater networks.','eqc_pumps',1)
ON DUPLICATE KEY UPDATE name=VALUES(name);

DELETE FROM statistics;
INSERT INTO statistics (id,label,value,suffix,`order`) VALUES
('st_disc','Engineering Disciplines','8','',1),
('st_ind','Industries Served','8','',2),
('st_svc','Core Services','8','',3),
('st_cov','Regional Coverage','EA','',4)
ON DUPLICATE KEY UPDATE label=VALUES(label),value=VALUES(value),suffix=VALUES(suffix),`order`=VALUES(`order`);

INSERT INTO site_settings (id,`key`,`value`) VALUES
('ss_hero_t','hero_title','Oil & Gas, LPG and Industrial Engineering Across East Africa'),
('ss_hero_s','hero_subtitle','Ventron Mechanical Systems Ltd delivers engineering and procurement for oil & gas terminals, LPG facilities, pipelines, firewater systems and industrial plants across Kenya and East Africa.'),
('ss_c_email','contact_email','info@ventronltd.com'),
('ss_c_phone','contact_phone','+254 180 707 774'),
('ss_c_addr','contact_address','Nairobi, Kenya'),
('ss_cta_t','cta_title','Have an Engineering Challenge?'),
('ss_cta_x','cta_text','Talk to our engineering team about your project requirements.')
ON DUPLICATE KEY UPDATE `value`=VALUES(`value`);

-- Portfolio projects: FULL versions live in seed-projects.sql (all 7, full depth).
-- Import seed-projects.sql after this file.

-- Sample articles: FULL versions live in seed-articles.sql (all 6, full depth).
-- Import seed-articles.sql after this file. Kept here as fallback stubs.
