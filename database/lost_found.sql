--
-- PostgreSQL database dump
--

\restrict XVd6jc6bhf93XPPDQyHRosxnmFcKy7nL5tWX1Ehm3CNzBF1Qs8m3CVeXUpUbUKs

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-12-01 23:14:54

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

DROP DATABASE lost_found;
--
-- TOC entry 5098 (class 1262 OID 25219)
-- Name: lost_found; Type: DATABASE; Schema: -; Owner: postgres
--

CREATE DATABASE lost_found WITH TEMPLATE = template0 ENCODING = 'UTF8' LOCALE_PROVIDER = libc LOCALE = 'English_United States.1252';


ALTER DATABASE lost_found OWNER TO postgres;

\unrestrict XVd6jc6bhf93XPPDQyHRosxnmFcKy7nL5tWX1Ehm3CNzBF1Qs8m3CVeXUpUbUKs
\connect lost_found
\restrict XVd6jc6bhf93XPPDQyHRosxnmFcKy7nL5tWX1Ehm3CNzBF1Qs8m3CVeXUpUbUKs

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 219 (class 1259 OID 25220)
-- Name: app_user; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.app_user (
    user_id character varying(10) NOT NULL,
    name character varying(100) NOT NULL,
    email_address character varying(254) NOT NULL,
    phone_number character varying(20),
    CONSTRAINT chk_user_email CHECK (((email_address)::text ~~ '%@%.%'::text)),
    CONSTRAINT chk_user_phone CHECK ((((phone_number)::text ~~ '08%'::text) OR ((phone_number)::text ~~ '+%'::text) OR (phone_number IS NULL)))
);


ALTER TABLE public.app_user OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 25243)
-- Name: category; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.category (
    category_id character varying(10) NOT NULL,
    category_name character varying(50) NOT NULL,
    description text
);


ALTER TABLE public.category OWNER TO postgres;

--
-- TOC entry 226 (class 1259 OID 25360)
-- Name: claim; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.claim (
    claim_id character varying(10) NOT NULL,
    claim_date date NOT NULL,
    claim_method character varying(20) NOT NULL,
    status character varying(20) NOT NULL,
    user_id character varying(10) NOT NULL,
    item_id character varying(10) NOT NULL,
    evidence_photo character varying(255),
    evidence_description text,
    pickup_date date,
    CONSTRAINT chk_claim_date CHECK ((claim_date <= CURRENT_DATE)),
    CONSTRAINT chk_claim_status CHECK (((status)::text = ANY ((ARRAY['Pending'::character varying, 'Approved'::character varying, 'Rejected'::character varying])::text[])))
);


ALTER TABLE public.claim OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 25383)
-- Name: claim_review; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.claim_review (
    review_id character varying(10) NOT NULL,
    review_date date NOT NULL,
    result character varying(20) NOT NULL,
    claim_id character varying(10) NOT NULL,
    staff_id character varying(20) NOT NULL,
    CONSTRAINT chk_review_result CHECK (((result)::text = ANY ((ARRAY['Approved'::character varying, 'Rejected'::character varying, 'In Review'::character varying])::text[])))
);


ALTER TABLE public.claim_review OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 25307)
-- Name: found_report; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.found_report (
    report_id character varying(10) NOT NULL,
    finder_name character varying(100) NOT NULL,
    report_date date NOT NULL,
    found_location character varying(150) NOT NULL,
    location_id character varying(10) NOT NULL,
    staff_id character varying(20) NOT NULL,
    item_id character varying(10) NOT NULL,
    CONSTRAINT chk_report_date CHECK ((report_date <= CURRENT_DATE))
);


ALTER TABLE public.found_report OWNER TO postgres;

--
-- TOC entry 224 (class 1259 OID 25288)
-- Name: item; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.item (
    item_id character varying(10) NOT NULL,
    item_name character varying(100) NOT NULL,
    found_date date NOT NULL,
    description text,
    status character varying(20) NOT NULL,
    category_id character varying(10) NOT NULL,
    CONSTRAINT chk_item_found_date CHECK ((found_date <= CURRENT_DATE)),
    CONSTRAINT chk_item_status CHECK (((status)::text = ANY ((ARRAY['Lost'::character varying, 'Found'::character varying, 'Claimed'::character varying, 'Unclaimed'::character varying, 'Disposed'::character varying])::text[])))
);


ALTER TABLE public.item OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 25234)
-- Name: location; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.location (
    location_id character varying(10) NOT NULL,
    location_name character varying(100) NOT NULL,
    building character varying(100) NOT NULL,
    floor smallint,
    CONSTRAINT chk_location_floor CHECK ((floor >= 0))
);


ALTER TABLE public.location OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 25268)
-- Name: staff; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.staff (
    user_id character varying(10) NOT NULL,
    staff_id character varying(20) NOT NULL,
    location_id character varying(10) NOT NULL
);


ALTER TABLE public.staff OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 25254)
-- Name: student; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.student (
    user_id character varying(10) NOT NULL,
    nim character varying(20) NOT NULL,
    major character varying(100)
);


ALTER TABLE public.student OWNER TO postgres;

--
-- TOC entry 5084 (class 0 OID 25220)
-- Dependencies: 219
-- Data for Name: app_user; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.app_user VALUES ('U001', 'Andi Pratama', 'andi.pratama@ipb.ac.id', '081234567801');
INSERT INTO public.app_user VALUES ('U002', 'Bunga Maharani', 'bunga.maharani@ipb.ac.id', '081234567802');
INSERT INTO public.app_user VALUES ('U003', 'Citra Lestari', 'citra.lestari@ipb.ac.id', '081234567803');
INSERT INTO public.app_user VALUES ('U004', 'Dimas Saputra', 'dimas.saputra@ipb.ac.id', '081234567804');
INSERT INTO public.app_user VALUES ('U005', 'Eka Putri', 'eka.putri@ipb.ac.id', '081234567805');
INSERT INTO public.app_user VALUES ('U006', 'Fajar Nugroho', 'fajar.nugroho@ipb.ac.id', '081234567806');
INSERT INTO public.app_user VALUES ('U007', 'Gita Permata', 'gita.permata@ipb.ac.id', '081234567807');
INSERT INTO public.app_user VALUES ('U008', 'Hendra Wijaya', 'hendra.wijaya@ipb.ac.id', '081234567808');
INSERT INTO public.app_user VALUES ('U009', 'Indah Sari', 'indah.sari@ipb.ac.id', '081234567809');
INSERT INTO public.app_user VALUES ('U010', 'Joko Santoso', 'joko.santoso@ipb.ac.id', '081234567810');


--
-- TOC entry 5086 (class 0 OID 25243)
-- Dependencies: 221
-- Data for Name: category; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.category VALUES ('C001', 'Electronics', 'Barang elektronik seperti laptop dan handphone');
INSERT INTO public.category VALUES ('C002', 'Accessories', 'Aksesori pribadi seperti jam dan kacamata');
INSERT INTO public.category VALUES ('C003', 'Stationery', 'Alat tulis dan perlengkapan belajar');
INSERT INTO public.category VALUES ('C004', 'Documents', 'Dokumen dan kartu identitas');
INSERT INTO public.category VALUES ('C005', 'Personal Items', 'Barang pribadi lainnya');


--
-- TOC entry 5091 (class 0 OID 25360)
-- Dependencies: 226
-- Data for Name: claim; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.claim VALUES ('CL001', '2026-11-02', 'Online', 'Pending', 'U001', 'I001', NULL, 'Laptop ASUS berwarna silver. Terdapat stiker kecil berbentuk bintang di bagian kanan atas laptop, dan ada goresan kecil di dekat touchpad.', NULL);
INSERT INTO public.claim VALUES ('CL003', '2026-11-06', 'Online', 'Rejected', 'U003', 'I003', NULL, 'Kartu mahasiswa atas nama Citra Lestari dengan NIM G140126003. Kartu memiliki sedikit goresan pada bagian depan dan sudut kanan bawah agak tertekuk.', NULL);
INSERT INTO public.claim VALUES ('CL004', '2026-11-08', 'Online', 'Pending', 'U004', 'I004', NULL, 'Botol minum berwarna biru dengan tutup hitam. Terdapat tulisan kecil pada bagian bawah botol dan sedikit bekas goresan di sisi kiri.', NULL);
INSERT INTO public.claim VALUES ('CL002', '2026-11-04', 'Offline', 'Approved', 'U002', 'I002', NULL, NULL, '2026-11-05');
INSERT INTO public.claim VALUES ('CL005', '2026-11-11', 'Offline', 'Approved', 'U005', 'I005', NULL, NULL, '2026-11-12');


--
-- TOC entry 5092 (class 0 OID 25383)
-- Dependencies: 227
-- Data for Name: claim_review; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.claim_review VALUES ('RV001', '2026-11-03', 'In Review', 'CL001', 'S001');
INSERT INTO public.claim_review VALUES ('RV002', '2026-11-05', 'Approved', 'CL002', 'S002');
INSERT INTO public.claim_review VALUES ('RV003', '2026-11-07', 'Rejected', 'CL003', 'S003');
INSERT INTO public.claim_review VALUES ('RV004', '2026-11-09', 'In Review', 'CL004', 'S004');
INSERT INTO public.claim_review VALUES ('RV005', '2026-11-12', 'In Review', 'CL005', 'S005');


--
-- TOC entry 5090 (class 0 OID 25307)
-- Dependencies: 225
-- Data for Name: found_report; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.found_report VALUES ('R001', 'Ahmad Fauzi', '2026-11-01', 'Gedung Kuliah Fakultas MIPA', 'L001', 'S001', 'I001');
INSERT INTO public.found_report VALUES ('R002', 'Siti Rahma', '2026-11-03', 'Kantin Green Corner', 'L002', 'S002', 'I002');
INSERT INTO public.found_report VALUES ('R003', 'Rizky Firmansyah', '2026-11-05', 'Ruang Kelas GWW', 'L003', 'S003', 'I003');
INSERT INTO public.found_report VALUES ('R004', 'Nadia Putri', '2026-11-07', 'Gedung Fakultas Pertanian', 'L004', 'S004', 'I004');
INSERT INTO public.found_report VALUES ('R005', 'Dewi Anggraini', '2026-11-10', 'Perpustakaan IPB', 'L005', 'S005', 'I005');


--
-- TOC entry 5089 (class 0 OID 25288)
-- Dependencies: 224
-- Data for Name: item; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.item VALUES ('I001', 'Laptop ASUS', '2026-11-01', 'Laptop ASUS berwarna silver', 'Found', 'C001');
INSERT INTO public.item VALUES ('I002', 'Jam Tangan', '2026-11-03', 'Jam tangan berwarna hitam dengan tali kulit', 'Claimed', 'C002');
INSERT INTO public.item VALUES ('I004', 'Kartu Mahasiswa', '2026-11-07', 'Kartu identitas mahasiswa IPB', 'Found', 'C004');
INSERT INTO public.item VALUES ('I003', 'Kalkulator Scientific', '2026-11-05', 'Kalkulator scientific berwarna hitam', 'Found', 'C003');
INSERT INTO public.item VALUES ('I005', 'Botol Minum', '2026-11-10', 'Botol minum stainless steel berwarna biru', 'Claimed', 'C005');


--
-- TOC entry 5085 (class 0 OID 25234)
-- Dependencies: 220
-- Data for Name: location; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.location VALUES ('L001', 'Front Desk', 'Gedung Rektorat', 1);
INSERT INTO public.location VALUES ('L002', 'Ruang Administrasi', 'Fakultas MIPA', 1);
INSERT INTO public.location VALUES ('L003', 'Pos Keamanan', 'GWW', 1);
INSERT INTO public.location VALUES ('L004', 'Bagian Akademik', 'Fakultas Pertanian', 2);
INSERT INTO public.location VALUES ('L005', 'Front Office', 'Perpustakaan IPB', 1);


--
-- TOC entry 5088 (class 0 OID 25268)
-- Dependencies: 223
-- Data for Name: staff; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.staff VALUES ('U006', 'S001', 'L001');
INSERT INTO public.staff VALUES ('U007', 'S002', 'L002');
INSERT INTO public.staff VALUES ('U008', 'S003', 'L003');
INSERT INTO public.staff VALUES ('U009', 'S004', 'L004');
INSERT INTO public.staff VALUES ('U010', 'S005', 'L005');


--
-- TOC entry 5087 (class 0 OID 25254)
-- Dependencies: 222
-- Data for Name: student; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public.student VALUES ('U001', 'G140126001', 'Ilmu Komputer');
INSERT INTO public.student VALUES ('U002', 'G140126002', 'Statistika');
INSERT INTO public.student VALUES ('U003', 'G140126003', 'Teknologi Pangan');
INSERT INTO public.student VALUES ('U004', 'G140126004', 'Manajemen');
INSERT INTO public.student VALUES ('U005', 'G140126005', 'Agronomi');


--
-- TOC entry 4897 (class 2606 OID 25231)
-- Name: app_user app_user_email_address_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.app_user
    ADD CONSTRAINT app_user_email_address_key UNIQUE (email_address);


--
-- TOC entry 4899 (class 2606 OID 25233)
-- Name: app_user app_user_phone_number_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.app_user
    ADD CONSTRAINT app_user_phone_number_key UNIQUE (phone_number);


--
-- TOC entry 4901 (class 2606 OID 25229)
-- Name: app_user app_user_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.app_user
    ADD CONSTRAINT app_user_pkey PRIMARY KEY (user_id);


--
-- TOC entry 4905 (class 2606 OID 25253)
-- Name: category category_category_name_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.category
    ADD CONSTRAINT category_category_name_key UNIQUE (category_name);


--
-- TOC entry 4907 (class 2606 OID 25251)
-- Name: category category_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.category
    ADD CONSTRAINT category_pkey PRIMARY KEY (category_id);


--
-- TOC entry 4923 (class 2606 OID 25372)
-- Name: claim claim_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.claim
    ADD CONSTRAINT claim_pkey PRIMARY KEY (claim_id);


--
-- TOC entry 4925 (class 2606 OID 25393)
-- Name: claim_review claim_review_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.claim_review
    ADD CONSTRAINT claim_review_pkey PRIMARY KEY (review_id);


--
-- TOC entry 4919 (class 2606 OID 25321)
-- Name: found_report found_report_item_id_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.found_report
    ADD CONSTRAINT found_report_item_id_key UNIQUE (item_id);


--
-- TOC entry 4921 (class 2606 OID 25319)
-- Name: found_report found_report_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.found_report
    ADD CONSTRAINT found_report_pkey PRIMARY KEY (report_id);


--
-- TOC entry 4917 (class 2606 OID 25301)
-- Name: item item_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.item
    ADD CONSTRAINT item_pkey PRIMARY KEY (item_id);


--
-- TOC entry 4903 (class 2606 OID 25242)
-- Name: location location_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.location
    ADD CONSTRAINT location_pkey PRIMARY KEY (location_id);


--
-- TOC entry 4913 (class 2606 OID 25275)
-- Name: staff staff_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff
    ADD CONSTRAINT staff_pkey PRIMARY KEY (user_id);


--
-- TOC entry 4915 (class 2606 OID 25277)
-- Name: staff staff_staff_id_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff
    ADD CONSTRAINT staff_staff_id_key UNIQUE (staff_id);


--
-- TOC entry 4909 (class 2606 OID 25262)
-- Name: student student_nim_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.student
    ADD CONSTRAINT student_nim_key UNIQUE (nim);


--
-- TOC entry 4911 (class 2606 OID 25260)
-- Name: student student_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.student
    ADD CONSTRAINT student_pkey PRIMARY KEY (user_id);


--
-- TOC entry 4933 (class 2606 OID 25378)
-- Name: claim fk_claim_item; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.claim
    ADD CONSTRAINT fk_claim_item FOREIGN KEY (item_id) REFERENCES public.item(item_id);


--
-- TOC entry 4934 (class 2606 OID 25373)
-- Name: claim fk_claim_student; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.claim
    ADD CONSTRAINT fk_claim_student FOREIGN KEY (user_id) REFERENCES public.student(user_id);


--
-- TOC entry 4929 (class 2606 OID 25302)
-- Name: item fk_item_category; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.item
    ADD CONSTRAINT fk_item_category FOREIGN KEY (category_id) REFERENCES public.category(category_id);


--
-- TOC entry 4930 (class 2606 OID 25332)
-- Name: found_report fk_report_item; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.found_report
    ADD CONSTRAINT fk_report_item FOREIGN KEY (item_id) REFERENCES public.item(item_id);


--
-- TOC entry 4931 (class 2606 OID 25322)
-- Name: found_report fk_report_location; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.found_report
    ADD CONSTRAINT fk_report_location FOREIGN KEY (location_id) REFERENCES public.location(location_id);


--
-- TOC entry 4932 (class 2606 OID 25327)
-- Name: found_report fk_report_staff; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.found_report
    ADD CONSTRAINT fk_report_staff FOREIGN KEY (staff_id) REFERENCES public.staff(staff_id);


--
-- TOC entry 4935 (class 2606 OID 25394)
-- Name: claim_review fk_review_claim; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.claim_review
    ADD CONSTRAINT fk_review_claim FOREIGN KEY (claim_id) REFERENCES public.claim(claim_id);


--
-- TOC entry 4936 (class 2606 OID 25399)
-- Name: claim_review fk_review_staff; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.claim_review
    ADD CONSTRAINT fk_review_staff FOREIGN KEY (staff_id) REFERENCES public.staff(staff_id);


--
-- TOC entry 4927 (class 2606 OID 25283)
-- Name: staff fk_staff_location; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff
    ADD CONSTRAINT fk_staff_location FOREIGN KEY (location_id) REFERENCES public.location(location_id);


--
-- TOC entry 4928 (class 2606 OID 25278)
-- Name: staff fk_staff_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.staff
    ADD CONSTRAINT fk_staff_user FOREIGN KEY (user_id) REFERENCES public.app_user(user_id);


--
-- TOC entry 4926 (class 2606 OID 25263)
-- Name: student fk_student_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.student
    ADD CONSTRAINT fk_student_user FOREIGN KEY (user_id) REFERENCES public.app_user(user_id);


-- Completed on 2026-12-01 23:14:55

--
-- PostgreSQL database dump complete
--

\unrestrict XVd6jc6bhf93XPPDQyHRosxnmFcKy7nL5tWX1Ehm3CNzBF1Qs8m3CVeXUpUbUKs

