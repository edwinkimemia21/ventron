-- Ventron portfolio — REAL project experience (company profile Parts I–V).
-- Upsert-safe: re-import to refresh. Challenge/solution intentionally blank
-- (never invent client narratives); scope + deliverables extracted from profile text.
SET NAMES utf8mb4;

DELETE FROM projects WHERE id='prj_mombasa';
DELETE FROM projects WHERE id='prj_athiriver';
DELETE FROM projects WHERE id='prj_eldoret';
DELETE FROM projects WHERE id='prj_thika';
DELETE FROM projects WHERE id='prj_westlands';
DELETE FROM projects WHERE id='prj_loadingrack';
DELETE FROM projects WHERE id='prj_ruiru';

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_seco_arms','Supply and Installation of Two Oil Loading Arms','seco-supply-installation-two-oil-loading-arms','Engineering, procurement, installation and commissioning of two loading arms for petroleum-product transfer, including interface coordination and…','Delivered for SECO in Kenya in 2023, this petroleum-transfer scope combined engineering, procurement, installation and commissioning of two oil loading arms within Ventron’s oil and gas engineering practice.',NULL,NULL,'- Engineering of two oil loading arms for petroleum-product transfer
- Procurement of arms and associated materials
- Installation at the transfer facility
- Interface coordination with existing systems
- Commissioning and functional testing','- Two installed oil loading arms
- Interface coordination record
- Commissioning and functional test records','Kenya','SECO',2023,'COMPLETED',1,1,'/petrol-storage.jpg','ind_petstor','svcoilgas01')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_ldc_pipeline','Vegetable-Oil Import Pipeline — Detailed Engineering Design','ldc-vegetable-oil-import-pipeline-design','Multidisciplinary detailed engineering covering process, mechanical, piping, civil, structural, electrical and instrumentation requirements for the…','Delivered for LDC in Kenya in 2024, this vegetable-oil import and transfer system was engineered across seven disciplines covering the full import chain.',NULL,NULL,'- Process engineering
- Mechanical engineering
- Piping engineering
- Civil works
- Structural works
- Electrical works
- Instrumentation','- Detailed engineering package covering process, mechanical, piping, civil, structural, electrical and instrumentation requirements','Kenya','LDC',2024,'COMPLETED',1,1,'/industrial.jpg','ind_indproc','svcpipe001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_total_hydrant','Firewater Hydrant Pipeline Repairs','totalenergies-firewater-hydrant-pipeline-repairs','Assessment and rehabilitation of the firewater hydrant pipeline, mechanical repairs, reinstatement, pressure testing and confirmation of system…','Delivered for TotalEnergies at its Lube Warehouse in Kenya in 2024, this fire-protection scope restored the firewater hydrant pipeline to verified integrity.',NULL,NULL,'- Assessment of the firewater hydrant pipeline
- Rehabilitation works
- Mechanical repairs
- Reinstatement
- Pressure testing
- Confirmation of system integrity','- Rehabilitated hydrant pipeline
- Pressure test records
- System integrity confirmation','Lube Warehouse, Kenya','TotalEnergies',2024,'COMPLETED',0,1,'/fire.jpg','ind_petstor','svcfire001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_vivo_lpg100','Engineering and Construction Management — 100 MT LPG Plant','vivo-energy-100mt-lpg-plant-epcm','Multidisciplinary engineering, construction coordination, contractor supervision, QA/QC and technical support through project delivery.','Delivered for Vivo Energy in Kenya in 2025, this 100 MT LPG plant scope combined multidisciplinary engineering with construction management through delivery.',NULL,NULL,'- Multidisciplinary engineering
- Construction coordination
- Contractor supervision
- QA/QC
- Technical support through project delivery','- Coordinated construction delivery
- Contractor supervision records
- QA/QC documentation','Kenya','Vivo Energy',2025,'COMPLETED',1,1,'/lpg.jpg','ind_lpg','svcpm0001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_shell_rail','Rail-Offloading System Design','shell-rail-offloading-system-design-nanyuki','Mechanical and hydraulic design of the petroleum rail-offloading system, including transfer philosophy, equipment interfaces and operational…','Delivered for Shell Vivo Energy in Nanyuki, Kenya in 2025, this petroleum rail-offloading scope covered mechanical and hydraulic design.',NULL,NULL,'- Mechanical design of the rail-offloading system
- Hydraulic design
- Transfer philosophy
- Equipment interfaces
- Operational considerations','- Mechanical design package
- Hydraulic design calculations
- Transfer philosophy document','Nanyuki, Kenya','Shell Vivo Energy',2025,'COMPLETED',0,1,'/oil.jpg','ind_petstor','svcpipe001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_gantry_wote','Loading Gantry Design and Supply of One Top-Loading Arm','seco-eni-loading-gantry-top-loading-arm-wote','Engineering of the loading-gantry arrangement, specification and supply of one top-loading arm, interface definition and technical delivery support.','Delivered for SECO / Eni in Wote, Kenya in 2025: engineering and supply of a top-loading arm on a loading-gantry arrangement.',NULL,NULL,'- Engineering of the loading-gantry arrangement
- Specification of one top-loading arm
- Supply of the arm
- Interface definition
- Technical delivery support','- Gantry arrangement engineering
- Loading-arm specification
- Supplied top-loading arm
- Interface definition record','Wote, Kenya','SECO / Eni',2025,'COMPLETED',0,1,'/petrol-storage.jpg','ind_petstor','svcoilgas01')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_murimi_tank','Sourcing and Delivery of 25 MT LPG Storage Tank','murimi-25mt-lpg-storage-tank-kitale','Technical specification review, international sourcing, vendor coordination, importation, logistics and delivery of the LPG storage vessel.','Delivered for Murimi Investment in Kitale, Kenya in 2025: international sourcing and delivery of a 25 MT LPG storage vessel.',NULL,NULL,'- Technical specification review
- International sourcing
- Vendor coordination
- Importation
- Logistics
- Delivery of the vessel','- Reviewed technical specification
- Coordinated vendor supply
- Delivered 25 MT LPG storage vessel','Kitale, Kenya','Murimi Investment',2025,'COMPLETED',0,1,'/lpg.jpg','ind_lpg','svcproc001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_murimi_pump','Supply of 50 m³/hr Firewater Pump','murimi-50m3hr-firewater-pump-kitale','Duty-point definition, pump sizing and selection, technical evaluation, procurement and supply for the facility firewater system.','Delivered for Murimi Investment in Kitale, Kenya in 2025: a 50 m³/hr firewater pump sized, evaluated and supplied for the facility firewater system.',NULL,NULL,'- Duty-point definition
- Pump sizing and selection
- Technical evaluation
- Procurement
- Supply','- Duty-point definition record
- Pump sizing and selection report
- Technical evaluation
- Supplied firewater pump','Kitale, Kenya','Murimi Investment',2025,'COMPLETED',0,1,'/fire.jpg','ind_lpg','svcfire001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_ldc_central','Industrial Centralisation Project','ldc-industrial-centralisation-project','Engineering design and construction management for boiler, hot-water, electrical and civil works supporting centralised plant utilities.','Delivered for LDC in Kenya in 2025: engineering design and construction management for centralised plant utilities.',NULL,NULL,'- Boiler works design
- Hot-water works design
- Electrical works design
- Civil works design
- Construction management','- Design package across boiler, hot-water, electrical and civil works
- Construction management records','Kenya','LDC',2025,'COMPLETED',0,1,'/industrial.jpg','ind_indproc','svcmech001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_eni_meter','Supply of Endress+Hauser Coriolis Mass Flowmeter','eni-seco-coriolis-mass-flowmeter','Instrument selection, technical compliance review, procurement and supply of a Coriolis mass flowmeter with project technical support.','Delivered for Eni / SECO in Kenya in 2025: selection, compliance review, procurement and supply of an Endress+Hauser Coriolis mass flowmeter.',NULL,NULL,'- Instrument selection
- Technical compliance review
- Procurement
- Supply
- Project technical support','- Compliant instrument selection
- Supplied Coriolis mass flowmeter
- Technical support record','Kenya','Eni / SECO',2025,'COMPLETED',0,1,'/utilities.jpg','ind_petstor','svcproc001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_kst_uganda','KST White-Oil Project','kst-white-oil-project-uganda','Mechanical engineering design support for a white-oil storage and handling development, coordinated with the wider multidisciplinary project.','Delivered in Uganda in 2025 as part of a consortium white-oil storage and handling development: mechanical engineering design support coordinated with the wider team.',NULL,NULL,'- Mechanical engineering design support
- Coordination with the multidisciplinary project team','- Mechanical design support package','Uganda','Consortium Project',2025,'COMPLETED',0,1,'/petrol-storage.jpg','ind_petstor','svcmech001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_total_tank','Fabrication and Installation of 6,000 L Diesel Tank','totalenergies-6000l-diesel-tank-jkia','Fabrication, installation and associated mechanical works for the diesel storage system, including connections and site integration.','Delivered for TotalEnergies at JKIA, Nairobi in 2025: fabrication and installation of a 6,000 L diesel storage tank with site integration.',NULL,NULL,'- Fabrication of the 6,000 L diesel tank
- Installation
- Connections
- Site integration and associated mechanical works','- Fabricated 6,000 L diesel tank
- Installed system with connections','JKIA, Nairobi','TotalEnergies',2025,'COMPLETED',0,1,'/mechanical.jpg','ind_petstor','svcmech001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_changamwe','Firefighting Hydraulic Study — Changamwe LPG Depot','totalenergies-changamwe-firefighting-hydraulic-study','Field assessment, flow review, hydraulic modelling and evaluation of firewater demand, storage, pumps, hydrants and monitors, followed by engineering…','Delivered for TotalEnergies at the Changamwe LPG Depot in Mombasa: a field-based firefighting hydraulic study of the depot firewater system.',NULL,NULL,'- Field assessment
- Flow review
- Hydraulic modelling
- Evaluation of firewater demand
- Evaluation of storage, pumps, hydrants and monitors
- Engineering recommendations','- Field assessment report
- Hydraulic model
- Demand and system evaluation
- Engineering recommendations','Mombasa, Kenya','TotalEnergies',2026,'ONGOING',1,1,'/fire.jpg','ind_lpg','svcfire001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_shell_foam','Foam and Firewater System Validation and Redesign','shell-foam-firewater-validation-redesign-nanyuki','Hydraulic validation of the existing protection system, identification of performance gaps and redesign recommendations aligned with credible fire…','Delivered for Shell Vivo Energy in Nanyuki: hydraulic validation and redesign of the foam and firewater protection system against credible fire scenarios.',NULL,NULL,'- Hydraulic validation of the existing system
- Identification of performance gaps
- Redesign recommendations aligned with credible fire scenarios','- Validation report
- Performance-gap register
- Redesign recommendations','Nanyuki, Kenya','Shell Vivo Energy',2026,'ONGOING',1,1,'/fire.jpg','ind_petstor','svcfire001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_shell_lpg_offload','LPG Offloading-System Design','shell-lpg-offloading-system-design-nairobi','Mechanical engineering and facility design for safe LPG receipt and offloading, including transfer arrangement, equipment selection and safeguarding…','Delivered for Shell Vivo Energy in Nairobi: mechanical engineering and facility design for safe LPG receipt and offloading.',NULL,NULL,'- Mechanical engineering
- Facility design
- Transfer arrangement
- Equipment selection
- Safeguarding considerations','- Facility design package
- Transfer arrangement
- Equipment selection schedule
- Safeguarding provisions','Nairobi, Kenya','Shell Vivo Energy',2026,'ONGOING',0,1,'/lpg.jpg','ind_lpg','svcoilgas01')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_eni_conveyor','High-Grade Rubber Conveyor for Oilseed Handling','eni-seco-rubber-conveyor-oilseed-handling','Technical evaluation, specification, procurement and supply of a conveyor component suitable for demanding oilseed-handling service.','Delivered for Eni / SECO in Kenya: evaluation, specification, procurement and supply of a high-grade rubber conveyor for oilseed handling.',NULL,NULL,'- Technical evaluation
- Specification
- Procurement
- Supply','- Technical evaluation
- Specification
- Supplied conveyor component','Kenya','Eni / SECO',2026,'ONGOING',0,1,'/industrial.jpg','ind_indproc','svcproc001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_hotwater','Hot-Water Piping Redesign and Heating-System Optimisation','hot-water-piping-redesign-heating-optimisation','Hydraulic assessment of the hot-water network, piping redesign, identification of system constraints and optimisation measures to improve heat…','Delivered for a confidential client in Kenya: hydraulic assessment, redesign and optimisation of the hot-water piping and heating system.',NULL,NULL,'- Hydraulic assessment of the hot-water network
- Piping redesign
- Identification of system constraints
- Optimisation measures for heat delivery and efficiency','- Hydraulic assessment
- Redesigned piping arrangement
- Optimisation measures','Kenya','Confidential Client',2026,'ONGOING',0,1,'/utilities.jpg','ind_util','svcmech001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_bsl_spm','Conceptual Design of Single Point Mooring Facility','bsl-single-point-mooring-kigamboni','Concept engineering for a marine petroleum-import facility, including SPM configuration, transfer philosophy, subsea/onshore interfaces and terminal…','Developed for BSL at Kigamboni, Tanzania: concept engineering for a marine petroleum-import facility around a single point mooring.',NULL,NULL,'- SPM configuration
- Transfer philosophy
- Subsea interfaces
- Onshore interfaces
- Terminal integration','- Concept engineering package covering configuration, transfer philosophy and interfaces','Kigamboni, Tanzania','BSL',2026,'DESIGN',0,1,'/oil.jpg','ind_oilgas','svcoilgas01')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_bsl_drc','Kasumbalesa and Lubumbashi Bulk Fuel Terminals and 65 km Multiproduct Pipeline','bsl-kasumbalesa-lubumbashi-terminals-pipeline-drc','Conceptual design of two bulk fuel terminals with a combined capacity of 90,000 m³, connected by a 65 km multiproduct pipeline. Scope includes…','Developed for BSL in the DRC: conceptual design of two bulk fuel terminals (90,000 m³ combined) linked by a 65 km multiproduct pipeline.',NULL,NULL,'- Terminal configuration
- Tank sizing
- Product segregation
- Receipt and dispatch systems
- Pipeline concept
- Utilities
- Preliminary cost development','- Conceptual design package
- Sizing and segregation basis
- Preliminary cost development','DRC','BSL',2026,'DESIGN',1,1,'/petrol-storage.jpg','ind_petstor','svccons001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_whiteoil_kampala','Conceptual Design of 150,000 m³ White-Oil Facility','white-oil-facility-150000m3-kampala','Concept development for a large bulk-fuel facility covering storage configuration, process systems, truck receipt and loading, utilities, fire…','Developed for a confidential client in Kampala, Uganda: concept development for a 150,000 m³ white-oil storage facility.',NULL,NULL,'- Storage configuration
- Process systems
- Truck receipt and loading
- Utilities
- Fire protection
- Multidisciplinary layouts
- Preliminary project definition','- Concept development package
- Multidisciplinary layouts
- Preliminary project definition','Kampala, Uganda','Confidential Client',2026,'DESIGN',0,1,'/oil.jpg','ind_petstor','svccons001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);

INSERT INTO projects (id,title,slug,excerpt,description,challenge,solution,scope,deliverables,location,client,year,status,featured,published,featured_image,industry_id,service_id) VALUES
('prj_murimi_gasdetect','LPG Gas-Detection System','murimi-lpg-gas-detection-system-kitale','Supply, installation, testing and commissioning of an LPG gas-detection system, including detector positioning, alarm interfaces and functional…','Delivered for Murimi Investment in Kitale, Kenya: supply, installation, testing and commissioning of an LPG gas-detection system.',NULL,NULL,'- Supply
- Installation
- Testing
- Commissioning
- Detector positioning
- Alarm interfaces
- Functional verification','- Installed gas-detection system
- Testing records
- Commissioning and verification records','Kitale, Kenya','Murimi Investment',2026,'ONGOING',0,1,'/lpg.jpg','ind_lpg','svcproc001')
ON DUPLICATE KEY UPDATE title=VALUES(title),excerpt=VALUES(excerpt),description=VALUES(description),challenge=VALUES(challenge),solution=VALUES(solution),scope=VALUES(scope),deliverables=VALUES(deliverables),location=VALUES(location),client=VALUES(client),year=VALUES(year),status=VALUES(status),featured=VALUES(featured),published=VALUES(published),featured_image=VALUES(featured_image),industry_id=VALUES(industry_id),service_id=VALUES(service_id);
