-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2023 at 09:40 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `advance_ecommerce_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `email_verified_at`, `password`, `created_at`, `updated_at`, `name`, `image`, `gender`, `phone`, `status`) VALUES
(1, 'superadmin@gmail.com', '2022-11-22 14:22:44', '$2y$10$vJhPB/QkGXT12WEqVHiHCODEJeF7WdBCfvClx10KEEyOT9oNPVjWu', '2022-10-27 06:18:53', '2023-08-21 18:46:11', 'Ahmad Raza', '1692276047.image.jpg', 'male', '03499153486', '0'),
(14, 'admin@gmail.com', NULL, '$2y$10$h4OcFNEps.kVADNm4gAqRe9OGdXGnZlgO1KJsqChWwsCSVZsokbWS', '2023-08-21 11:32:33', '2023-08-21 18:46:36', 'Admin', NULL, NULL, NULL, '0'),
(15, 'manager@gmail.com', NULL, '$2y$10$bkn7CBeLkolNMAWleTucku5Hh85r9uXM6Zxwn.Nno9TtSu.Ltb5eS', '2023-08-21 17:45:14', '2023-08-21 18:46:48', 'manager', NULL, NULL, NULL, '0'),
(16, 'analyzer@gmail.com', NULL, '$2y$10$wGXkyfmEn3qlexOf6A3yhOb1..Hc.wDCFypswpyNlY.2DtEuOwrzy', '2023-08-21 17:45:42', '2023-08-21 18:47:00', 'analyzer', '1692617957.image.png', 'female', '123456789', '0');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT '0' COMMENT '0:active, 1:Inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(5, 'Motivation', 'motivation', '0', '2023-09-19 20:22:37', '2023-09-19 20:22:37'),
(6, 'Health', 'health', '0', '2023-09-19 20:23:32', '2023-09-19 20:23:32');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `web_url` varchar(255) NOT NULL,
  `comment` varchar(255) NOT NULL,
  `blog_id` int(11) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT '0',
  `parent_id` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`id`, `name`, `email`, `web_url`, `comment`, `blog_id`, `status`, `parent_id`, `created_at`, `updated_at`) VALUES
(7, 'Ahmad Raza', 'briskbase007@gmail.com', 'ahmaadraza', 'This content is wonderful', 3, '0', 0, '2023-09-25 19:22:21', '2023-09-25 19:22:21'),
(10, 'Anonymous', '', '', 'Yes you are right', 3, '0', 7, '2023-09-25 19:27:28', '2023-09-25 19:27:28'),
(11, 'Ali Raza', 'engr.ahmadraza348@gmail.com', 'test', 'This content is amazing', 1, '0', 0, '2023-09-25 22:08:15', '2023-09-25 22:08:15'),
(12, 'Anonymous', '', '', 'yes', 1, '0', 11, '2023-09-25 22:08:38', '2023-09-25 22:08:38');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `featured_image` varchar(255) NOT NULL,
  `meta_title` varchar(255) NOT NULL,
  `meta_description` varchar(255) NOT NULL,
  `long_description` longtext NOT NULL,
  `meta_tags` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '1=inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `category_id`, `featured_image`, `meta_title`, `meta_description`, `long_description`, `meta_tags`, `meta_keywords`, `status`, `created_at`, `updated_at`) VALUES
(1, 6, 'images/posts/v0WOUAT0jzVxD6LIHQjmXgsPUgYYPIs0EyHUEteh.webp', 'Drink Water First Thing in the Morning!', 'In your everyday work, your body has exerted energy and power. That’s the reason why you are trying to soothe yourself through hydration. But, becaus', '<p><br></p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">In your everyday work, your body has exerted energy and power. That’s the reason why you are trying to soothe yourself through hydration. But, because of a hectic day, drinking plenty of water in a day is underrated for some. &nbsp;But did you know that drinking water first thing in the morning has many health benefits?</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Your body is craving water when you wake up in the morning. As soon as you get up, grab and quench a glass of water, and your health will be more than rejuvenated in more ways than you can imagine.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Did you know the secret of Japanese women in their flawless porcelain skin and slim, toned figures? Many attest that the Japanese have this kind of ritual in drinking water on an empty stomach immediately after waking up every morning.</p><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal;\"><span style=\"font-weight: 700;\">Drinking-Water is So Important!</span></h2><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">The human body comprises more than 50% of water, so it’s important to keep it fresh and topped up to keep the body working properly. Remember, once the body’s water requirement is not met, it has various unfavorable short-term and long-term health consequences.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Suppose you have been dehydrated for a long period. In that case, it can lead to several health problems like rheumatoid arthritis, migraines, angina, colitis, dyspepsia, hypertension, obesity, hemorrhoids, breast cancer, pulmonary tuberculosis, kidney stones, sinusitis, and worst is uterine cancers.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Help your body to better avoid these conditions by drinking water after waking up and keeping your body hydrated throughout the day. Start it now. Start it today!</p><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><span style=\"font-weight: 700;\">Doing Water Treatment</span></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">This water treatment is a demonstrated technique for treating body disorders, menstrual problems, and eye-related disorders. Likewise, you will feel empowered the entire day after following this water treatment.&nbsp;</span></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><ul style=\"margin-bottom: 30px; margin-left: 35px; padding-left: 30px; list-style-position: outside; list-style-type: disc;\"><li style=\"margin-bottom: 0.4em;\"><span data-preserver-spaces=\"true\">Drink around 160 ml of water four times right after waking up, before brushing, and on an empty stomach.&nbsp;</span></li><li style=\"margin-bottom: 0.4em;\"><span data-preserver-spaces=\"true\">Try not to eat anything for the following 45 minutes.&nbsp;</span></li><li style=\"margin-bottom: 0.4em;\"><span data-preserver-spaces=\"true\">Drink water at least 30 minutes before eating, yet not during the next two hours after breakfast, lunch, and supper. If you can\'t drink four glasses of water on an empty stomach, you can start with one glass or however much your body sustains. You can slowly increase the admission of water till you arrive at the ideal level of 640 ml.</span></li></ul></div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 60px;\"><em><span style=\"font-weight: 700;\">When can I expect results?</span></em></h3><ul style=\"margin-bottom: 30px; margin-left: 35px; list-style-position: outside; list-style-type: disc; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><ul style=\"margin-top: 4px; margin-bottom: 5px; margin-left: 35px; list-style-position: outside; list-style-type: circle;\"><li style=\"margin-bottom: 0.4em;\">Allow 30 days for diabetes or high blood pressure patients.</li><li style=\"margin-bottom: 0.4em;\">Allow ten days for those who suffer from constipation and gastritis.</li><li style=\"margin-bottom: 0.4em;\">Allow 90 days for TB patients.&nbsp;</li></ul></ul><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal;\"><span style=\"font-weight: 700;\">Drink Water First Thing in the Morning!&nbsp;<em>See What Happens</em></span></h2><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">&nbsp;There is an easier way to enjoy the amazing benefits of water and improve your general well-being. All you have to do is to drink water after you wake up in the morning. It may sound so easy, but many people missed to do it.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">&nbsp;As you know, water provides plenty of benefits, that’s why you must start your days with a glass of water. Well, maybe after reading these benefits, you’ll get started. Now, we want to give you the&nbsp;<span style=\"font-weight: 700;\"><em>10 Amazing Benefits</em></span>&nbsp;<span style=\"font-weight: 700;\"><em>You Get on an Empty Stomach</em></span>&nbsp;and see what happens.</p><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">1. Drinking water first thing in the morning immediately helps rehydrate the body.</span></h2><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><span style=\"font-weight: 700;\"><img src=\"https://cdn.shopify.com/s/files/1/1172/5864/files/z_54caf38a-cbe2-4893-aacc-cff8e3023941_480x480.jpg?v=1634533813\" alt=\"\" style=\"border-style: none; margin: 0px; width: 100%;\"></span></p><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Your six to eight hours of sleep is a long period to go without any water consumption. Drinking&nbsp;two or three glasses of water right when you wake up is a good way to rehydrate your body quickly.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">&nbsp;It also helps you with moving the lower bowels for regularity in the&nbsp;mornings.</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">2. Drinking water first thing in the morning increases your level of alertness.</span></h2><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><span style=\"font-weight: 700;\"><img src=\"https://cdn.shopify.com/s/files/1/1172/5864/files/x_5ceadb08-62ea-4c17-9d2b-fad1e103e668_480x480.jpg?v=1634533823\" alt=\"\" style=\"border-style: none; margin: 0px; width: 100%;\"></span></p><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">One of the main indicators of fatigue and tiredness is you are dehydrated. Without anything to consume after a long period, the first thing you ingest in the morning can be a shock to the body.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">&nbsp;If that first thing is water, it will get your body work-ready and boost your alertness and low energy levels. Remember that if you don’t stay hydrated, your physical performance can suffer. Give&nbsp;<span style=\"font-weight: 700;\">the water</span>&nbsp;a shot instead of coffee or tea to kick start your day.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span style=\"font-weight: 700;\">More information</span>: Water can stimulate the faster growth of red blood cells in your system and generates more oxygen in your blood. The combination of these two factors will give you a good burst of energy.&nbsp;</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">3. Drinking water first thing in the morning helps fuel your brain.</span></h2><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Our brain is made up of over 70% water, and continuing to hydrate helps maintain optimal brain activity. When you’re not adequately hydrated, your brain operates on less fuel, and you can feel drained or even experience fatigue or mood fluctuations.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">It can also further leads to significant reductions in memory and brain performance.</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">4. Drinking water first thing in the morning can help you fight sicknesses and strengthens the immune system.</span></h2><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Drinking water on an empty stomach helps bring balance to your immune system. It will help your body avoid falling sick as often and keeping viruses at bay.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">&nbsp;A strong immune system will surely keep you safe from various diseases and prevent you from any illnesses.</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">5. Drinking water first thing in the morning helps get rid of the toxins in your body.</span></h2><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">A few glasses of water in the morning can help flush out all the toxins that stores in your body overnight. As you drink water, it naturally stimulates movement in your bowels and also helps regularize your morning spree to the bathroom.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">&nbsp;During the night, your body repairs itself and casts out all the toxins in the body. As you drink water on an empty stomach in the morning, you will surely flush out these harmful toxins, leaving a fresh and healthy body.</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">6. Drinking water first thing in the morning jump-starts your metabolism.</span></h2><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">According to studies, drinking water on an empty stomach can increase your metabolic rate. This is very important, especially for those people who are on a strict diet. When there is an increased metabolic rate, it means that your digestive system has improved.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">The needed carbohydrates and proteins that you consume daily are metabolized and transported through water all over your body. Having a sufficient amount of water in your system will help fire up your metabolism, which can help with your diet.</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">7. Drinking water first thing in the morning reinforces healthy weight loss.</span></h2><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">As you drink water in the morning on an empty stomach and release all the toxins and hence improve your digestive systems, you will feel less hungry, and all your cravings for that day will be reduced. Thus, it will prevent you from gaining weight caused by overeating.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">&nbsp;<img alt=\"\" src=\"https://cdn.shopify.com/s/files/1/1172/5864/files/32450290400_abf8728d33_z_large.jpg?v=1544930568\" style=\"border-style: none; width: 100%;\"></div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 60px;\"><span style=\"font-weight: 700;\"><em>Did you know?</em></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 60px;\">Consuming up to 500ml of water 30 minutes before your meals three times a day for 12 weeks helped lose 2 kilos of body weight. Yes, that’s true!</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 60px;\">So start your day by consuming water about 30-minutes before you eat. What are you waiting for? Set your time now.</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">8. Drinking water first thing in the morning improves complexion and skin radiance.</span></h2><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Since drinking water first thing in the morning helps release toxins in the body, eliminating these toxins from the blood means keeps your skin glowing, healthy, and radiant.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Dehydration is one of the primary causes of wrinkles in your skin, dark patches, and deep pores in the skin. Keeping your body hydrated as the day starts helps promote a sustained blood flow to your skin and releases toxins from your system.&nbsp;</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">9. Drinking water first thing in the morning prevents kidney stones and protects your colon and bladder from infections.</span></h2><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Drinking water on an empty stomach increases the body’s efficiency to fight against infections. As being mentioned above, drinking water right after you wake up will help flush out toxins. As water keeps your body hydrated, it is vital for the proper functioning of internal organs.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">&nbsp;<img alt=\"\" src=\"https://cdn.shopify.com/s/files/1/1172/5864/files/104098326_s_large.jpg?v=1544930630\" style=\"border-style: none; width: 100%;\"></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">When you drink water immediately after waking up, it helps in preventing kidney stones and bladder infections. That is why you need to drink water on an empty stomach because it dilutes the acids, which lead to stones in the kidney. The more water you drink, the more you will be protected from various kinds of bladder infections.</div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\">10. Drinking water first thing in the morning promotes the growth of healthy hair.</span></h2><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">You might not believe nor notice it, but if you&nbsp;make it a habit to drink water first thing in the morning on an empty stomach, it directly impacts the condition of your hair. The roots of the hair can become dry, rough, and brittle if there is an insufficient amount of water.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">&nbsp;<img alt=\"\" src=\"https://cdn.shopify.com/s/files/1/1172/5864/files/6129332582_4d107e83cf_z_large.jpg?v=1544930639\" style=\"border-style: none; width: 100%;\"></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Furthermore, water is needed to transport the vitamins they need as well at all times. Water makes up to 1/4th of the hair, and therefore insufficient water intake can make the occur some hair problems. Regular intake of water improves and enhances the quality of hair.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">So, if you want to maintain the glow of your hair, give your hair more hydration at the start of your day.</div><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Water possesses certain properties that help improve your health. Never get tired to drink a glass of water on an empty stomach every day to experience these benefits.</p><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal;\"><span style=\"font-weight: 700;\">How much water to drink upon waking up?&nbsp;</span></h2><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><span data-preserver-spaces=\"true\">You may already have an idea how much water you\'ll drink immediately after waking up, but how much exactly is it? Well, it depends.&nbsp;</span></p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><span data-preserver-spaces=\"true\">You may have to differ the sum of liquid you take in a day depending on various factors. However, it\'s a decent practice to drink at least a glass of water toward the beginning of the day just after waking up.&nbsp;</span></p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><span data-preserver-spaces=\"true\">Below are a couple of the factors to consider:&nbsp;</span></p><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><em><span style=\"font-weight: 700;\">Exercise&nbsp;</span></em></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">Specific individuals have a morning exercise routine. It may very well be yoga, CrossFit, or another type of high-intensity workout.&nbsp;</span></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">If your morning begins with an exercise that makes you sweat, drink up. Drink more water to make up for the fluid losses.&nbsp;</span></div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><em><span style=\"font-weight: 700;\">Environment&nbsp;</span></em></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">In case you\'re traveling, odds are your sleep environment, and your location may change.&nbsp;</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">A hot or humid climate can make you sweat during the evening or even in the first part of the day.&nbsp;</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">When you\'re in such a climate, consider drinking more water when you wake up.&nbsp;</span></div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><em><span style=\"font-weight: 700;\">Pregnancy or breastfeeding</span></em></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">The fetus contains around 94% of water.&nbsp;</span></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">So in case, you\'re pregnant or breastfeeding, drink more water and additional liquid to remain hydrated.&nbsp;</span></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">The Office on Women\'s Health&nbsp;</span><a target=\"_blank\" href=\"https://www.womenshealth.gov/\" class=\"editor-rtfLink\" rel=\"noopener noreferrer\" style=\"color: rgb(241, 60, 88); background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\">urges pregnant women</a><span data-preserver-spaces=\"true\">&nbsp;to drink around 10 cups (2.4 liters) of liquids every day.&nbsp;</span></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Also, your liquid admission should be around 13 cups (3.1 liters) consistently for women who breastfeed.&nbsp;</div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><em><span style=\"font-weight: 700;\">Sickness&nbsp;</span></em></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">A sick or ill body loses liquids.&nbsp;</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">If you have diarrhea or fever, or influenza, drink more water to cover the losses of liquids.&nbsp;</span></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">In case that is you, think about drinking more water.</span></div><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal;\"><span style=\"font-weight: 700;\">Ten signs you\'re drinking too much water.</span></h2><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Yes, we can all agree that drinking water is really important. There is, however, such a thing as more than enough.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Water is vital to the human body, and staying hydrated should be a top priority for anyone looking to maintain a healthy lifestyle. You can, however, actually take your quest for hydration too far.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Experts recommend that healthy adults drink between 9-13 cups of fluids per day. Drinking too much water can cause some side effects that range from frustrating to life-threatening.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Here are some signs if your drinking water too much.</p><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><a href=\"https://www.smithsonianmag.com/smart-news/forget-your-hydration-rules-just-drink-when-youre-thirsty-180950290/\" style=\"color: rgb(241, 60, 88); background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial; font-weight: inherit;\"><span style=\"font-weight: 700;\"><em>When you\'re drinking water even, you\'re not thirsty.</em></span></a></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Overhydrating is dangerous because it can lead to an imbalance of electrolytes in the body. If you consume too much water, there may not be enough of these electrolytes in your blood to keep your body working properly.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"></div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><em><span style=\"font-weight: 700;\">When you’re not leaving the house without a water bottle.</span></em></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">In case you carry around your water bottle the entire day and promptly refill it when it drains, you might be drinking a lot of water. Continually adding water to your body can bring about low sodium levels in your blood, making all cells in your body swell. As&nbsp;</span><span data-preserver-spaces=\"true\">indicated&nbsp;</span><span data-preserver-spaces=\"true\">by Tamara Hew-Butler, Ph.D., an exercise science professor at Oakland University in Rochester, MI, this can turn out to be especially dangerous when your mind begins to enlarge.&nbsp;</span></div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><em><span style=\"font-weight: 700;\">When your urine is completely clear. &nbsp;</span></em></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Your urine should be a pale yellow color. You might know that dark-colored urine can be a sign of dehydration, but that doesn\'t mean that you should aim to produce completely clear urine.</div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"font-weight: 700;\"><em><span style=\"text-decoration-line: underline;\">When you get up multiple times during the night to urinate.</span>&nbsp;&nbsp;</em></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Talk to your doctor if you frequently have to get out of bed. Most people urinate six or seven times every 24 hours, according to&nbsp;<a title=\"Medical News Today\" href=\"https://www.medicalnewstoday.com/articles/70782.php\" style=\"color: rgb(241, 60, 88); background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\">Medical News Today</a>. If you find yourself urinating more frequently and needing to wake up at night to use the bathroom, you may be drinking too much water.</div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><em><span style=\"font-weight: 700;\"><a href=\"https://www.cancer.org/treatment/treatments-and-side-effects/physical-side-effects/swelling.html\" style=\"color: rgb(241, 60, 88); background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial; font-weight: inherit;\">When your feet, hands, or lips are swollen.&nbsp;</a></span></em></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Your body might be retaining excess fluid. One sign that you\'re experiencing an electrolyte imbalance is swelling in the hands, feet, or lips.</div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><span style=\"font-weight: 700;\"><em>When you have a lingering headache.</em></span></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">A throbbing headache might be a sign that your brain is experiencing some slight swelling due to overhydrating. In extreme cases, drinking too much water and lowering the sodium concentration in your blood can cause your brain to swell dangerously. This can lead to irreversible brain damage, seizures, coma, or death.</div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><span style=\"font-weight: 700;\"><em>When your muscles feel shaky or weak.</em></span></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">Are you feeling unusually shaky when you go for a run? Drinking too much water can cause muscle weakness, spasms, or cramps. If your muscle pain or weakness continues even after you\'ve reduced your water intake, it\'s worth checking in with a doctor.</div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><span style=\"font-weight: 700;\"><em>When you\'re constantly fatigued.</em></span></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\">It\'s possible that drinking too much water could be the cause of your sleepiness. If you\'re getting enough sleep but still feel tired, one possible cause might be overhydration. Try cutting back on excessive water intake to see if overhydration might be causing your lingering fatigue.</div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"></div><h3 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.4; font-size: 1.47059em; color: rgb(85, 85, 85); letter-spacing: normal; padding-left: 30px;\"><span style=\"text-decoration-line: underline;\"><em><span style=\"font-weight: 700;\">When you experience confusion or disorientation.</span></em></span></h3><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">One indication of overhydration or water intoxication is a feeling of confusion or disorientation. This is connected to falling levels of electrolytes, like sodium, in the body.&nbsp;</span></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">In extreme cases, drinking a lot of water and bringing down the sodium concentration in your blood can make your brain swell severely.&nbsp;</span></div><div style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px; padding-left: 30px;\"><span data-preserver-spaces=\"true\">If you start encountering side effects, similar to confusion, seizures, or loss of consciousness, you might need to look for immediate medical help.</span></div><ul style=\"margin-bottom: 30px; margin-left: 35px; list-style-position: outside; list-style-type: disc; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"></ul><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal;\"><span style=\"font-weight: 700;\">&nbsp;</span><span style=\"font-weight: 700;\">WATER: It’s refreshing!</span></h2><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><span style=\"font-weight: 700;\">&nbsp;</span>Gulping water after you wake up in the morning is refreshing and makes you feel good. Clean and safe drinking water first thing in the morning surely has many health benefits, especially when drinking with&nbsp;<a title=\"Berkey Water Filters\" href=\"https://theberkey.com/\" style=\"color: rgb(241, 60, 88); background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><span style=\"font-weight: 700;\">Berkey Water Filters</span></a>&nbsp;at home.&nbsp;</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Berkey Water Filters provide your home with clean and safe drinking water in any impending situation. In drinking water first thing in the morning, you can always rely on this water filter as it supplies you with amazing water filtration products for everyday use.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">It’s given that every household would only want that quenching and worry-free equipment such as&nbsp;<a title=\"Berkey removes bacterias\" href=\"https://theberkey.com/blogs/water-filter/why-the-berkey-systems-are-the-best-personal-water-filters-that-remove-bacteria\" style=\"color: rgb(241, 60, 88); background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><span style=\"font-weight: 700;\"><em>Berkey Water Filters</em></span></a>. It is the easiest and most efficient method in ensuring the quality of drinking water, especially on an empty stomach.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">&nbsp;<a title=\"Berkey Water Filter\" href=\"https://theberkey.com/\" style=\"color: rgb(241, 60, 88); background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><img alt=\"\" src=\"https://cdn.shopify.com/s/files/1/1172/5864/products/Royal-Berkey_1024x1024_101b79c8-2637-4662-9151-577c93f41ea0_large.jpg?v=1490688578\" style=\"border-style: none; margin: 0px; width: 100%;\"></a></p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">When you encounter water contamination, the best way to respond is to seek help from an expert, but Berkey systems are the best personal water filter that should be considered.</p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">Here are its key features that keep you protected every day in drinking water first thing in the morning on an empty stomach:</p><ul style=\"margin-bottom: 30px; margin-left: 35px; list-style-position: outside; list-style-type: disc; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><li style=\"margin-bottom: 0.4em;\">It will give safe, clean drinking water from any fresh-water sources</li><li style=\"margin-bottom: 0.4em;\">Being compact implies you can take it wherever you have to go to stay safe.</li><li style=\"margin-bottom: 0.4em;\">Its durability implies it will withstand appalling conditions.</li><li style=\"margin-bottom: 0.4em;\">Simple to clean with sturdy stainless steel construction</li></ul><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\">&nbsp;With a choice of different models of this water filter to provide clean and safe drinking water, you can be sure of simply the right&nbsp;<em>fit</em>&nbsp;for your situation, whether drinking water at home, in the office or where you at.</p><h2 style=\"font-family: Asap, HelveticaNeue, &quot;Helvetica Neue&quot;, sans-serif; font-weight: 400; margin: 2em 0px 15px; line-height: 1.3; font-size: 1.82353em; color: rgb(85, 85, 85); letter-spacing: normal;\"><span style=\"font-weight: 700;\">Does Water Temperature Matter?&nbsp;</span></h2><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><span data-preserver-spaces=\"true\">You are contemplating whether there\'s an \"ideal\" temperature for your drinking water? Regardless of whether you drink warm or cold water doesn\'t make any difference that much. While room temperature water is suggested for maximum digestion, the main thing is to drink sufficient water to rehydrate your body in the first part of the day and keep it hydrated for the entire day.&nbsp;</span></p><p style=\"margin-bottom: 15px; color: rgb(85, 85, 85); font-family: Arial, &quot;Helvetica Neue&quot;, Helvetica, sans-serif; font-size: 17px;\"><span data-preserver-spaces=\"true\">Beginning your day with water is perhaps the best habit you can make – and it\'s simple! Keep a glass of water close to your end table so you can, in a real sense, get it as you get up. Or on the other hand, you can pour yourself a glass and have it while you wait for your coffee to finish brewing. You\'ll gain many benefits from adding this one essential task to your morning routine!</span></p>', 'test', '[{\"value\":\"health\"},{\"value\":\"water\"}]', 0, '2023-09-19 22:12:05', '2023-09-21 13:08:28');
INSERT INTO `blog_posts` (`id`, `category_id`, `featured_image`, `meta_title`, `meta_description`, `long_description`, `meta_tags`, `meta_keywords`, `status`, `created_at`, `updated_at`) VALUES
(3, 5, 'images/post/eHZ5PYJbFh6ZnGFTNcAHL4fD9rKwdxN7tsK1GKIa.jpg', '4 Amazing Motivational Blogs to Inspire You', 'Motivation is a strong, yet a very delicate feeling that’s brilliant at playing its games with us. On some days, it’ll show up like an energetic', '<div class=\"entry-content\"><p style=\"margin: 0 0 var(--gap-base);\">Motivation is a strong, yet a very delicate feeling that’s brilliant at playing its games with us. On some days, it’ll show up like an energetic and enthusiastic friend and pump you up with all the excitement for the slightest of things.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">At other times, you’ll find yourself in a well of laziness that echoes&nbsp;<a href=\"https://community.thriveglobal.com/stories/the-science-behind-procrastination-and-how-youll-beat-it/\" style=\"transition: none 0s ease 0s;\">procrastination and delaying tactics</a>. And no matter how hard you try, getting out of this trap is absolutely unworkable.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">But if you want to gain success in life, times like this shouldn’t weigh you down. A good way of getting rid of feelings of demotivation and procrastination is to read motivational blogs that can inspire you.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\"><img src=\"data:image/webp;base64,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\" data-filename=\"8c7311f8e486d2ad1d94b63010fdbfefffdf5ecd-1600x900.webp\" style=\"width: 1048.47px;\"><br></p><p style=\"margin: 0 0 var(--gap-base);\">Here are a few motivational blogs that can help you ditch any demoralizing feelings that come your way.&nbsp;</p><h2 class=\"wp-block-heading\" style=\"margin: var(--gap-md) 0; font-family: var(--font-sans); font-size: var(--text-4xl); font-weight: var(--font-medium); line-height: var(--leading-tight); letter-spacing: var(--tracking-tight); color: var(--color-gray-900);\">1.&nbsp;<a href=\"https://www.dumblittleman.com/\" style=\"transition: none 0s ease 0s;\">Dumb Little Man – Tips for Life</a></h2><p style=\"margin: 0 0 var(--gap-base);\">Dumb Little Man is a truly inspiring and motivational blog for anyone who’s feeling lazy, dejected, disconnected, or depressed.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">It offers&nbsp;<a href=\"https://memberpress.com/how-to-create-great-blog-content/\" style=\"transition: none 0s ease 0s;\">great content&nbsp;</a>for its audience that can be super helpful for entrepreneurs, freelancers, students, or any individual who’s looking for inspiration in general.</p><p style=\"margin: 0 0 var(--gap-base);\">It has seven different categories, each created with the sole objective of helping readers find a solution to their problems.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">In each of these categories, they publish content related to relationships, lifehacks, happiness, success, money, and health. They also have a section that offers how-to content.</p><h2 class=\"wp-block-heading\" style=\"margin: var(--gap-md) 0; font-family: var(--font-sans); font-size: var(--text-4xl); font-weight: var(--font-medium); line-height: var(--leading-tight); letter-spacing: var(--tracking-tight); color: var(--color-gray-900);\">2.&nbsp;<a href=\"https://www.lifehack.org/\" style=\"transition: none 0s ease 0s;\">Lifehack – The University of Life</a>&nbsp;</h2><p style=\"margin: 0 0 var(--gap-base);\">Lifehack is a powerful blog that’ll help you learn practical life skills to achieve the quality life that you deserve. This blog offers all sorts of content to help you stay happy and find purpose in life.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">Here you can read about health, lifestyle, parenting, productivity, psychology, relationships, communication, technology, work,&nbsp;<a href=\"https://wholesalesuiteplugin.com/30-growth-hacks-increase-wholesale-sales/\" style=\"transition: none 0s ease 0s;\">growth hacks</a>, and a lot more.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">Basically, this blog can be your go-to platform for finding a solution to any problem that’s coming your way.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">It also offers various life skill courses and free classes that you can benefit from. If you don’t like reading blog posts, you can watch their lifehack shows that are super engaging to watch.&nbsp;</p><h2 class=\"wp-block-heading\" style=\"margin: var(--gap-md) 0; font-family: var(--font-sans); font-size: var(--text-4xl); font-weight: var(--font-medium); line-height: var(--leading-tight); letter-spacing: var(--tracking-tight); color: var(--color-gray-900);\">3.&nbsp;<a href=\"https://addicted2success.com/\" style=\"transition: none 0s ease 0s;\">Addicted 2 Success</a></h2><p style=\"margin: 0 0 var(--gap-base);\">Just like the name suggests, Addicted 2 Success is another amazing blog that can inspire you to achieve success and happiness in life.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">It publishes the different types of content in the form of written blogs, videos, and&nbsp;<a href=\"https://www.isitwp.com/start-podcast-wordpress/\" style=\"transition: none 0s ease 0s;\">podcasts</a>&nbsp;that you’ll find very interesting to read, watch and listen to.</p><p style=\"margin: 0 0 var(--gap-base);\">You’ll also find some fantastic collection of quotes that can act as an eye-opener and show you the&nbsp;<a href=\"https://community.thriveglobal.com/stories/the-true-meaning-of-life/\" style=\"transition: none 0s ease 0s;\">true meaning of life</a>.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">Whether it’s about making your presence felt in general life, improving your skills to become a good entrepreneur and leader, or finding inner peace, this blog can be the best platform for anyone to boost their morale.&nbsp;&nbsp;</p><h2 class=\"wp-block-heading\" style=\"margin: var(--gap-md) 0; font-family: var(--font-sans); font-size: var(--text-4xl); font-weight: var(--font-medium); line-height: var(--leading-tight); letter-spacing: var(--tracking-tight); color: var(--color-gray-900);\">4.&nbsp;<a href=\"https://alden-tan.com/\" style=\"transition: none 0s ease 0s;\">Alden Tan.com – Only Real Sh*t</a></h2><p style=\"margin: 0 0 var(--gap-base);\">Alden Tan.com’s uses a strong tagline –&nbsp;<span style=\"font-weight: bolder;\">Only Real Sh*t</span>, to describe what his blog is about. The main motive of this blog is to help people help themselves.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">Alden Tan is a young blogger from Singapore whose father died of the rare ALS (Amyotrophic Lateral Sclerosis) disease when he was still a kid. It’s the same disease that killed Stephen Hawkings.</p><p style=\"margin: 0 0 var(--gap-base);\">According to him, he has learned many life lessons since then. So he&nbsp;<a href=\"https://www.wpbeginner.com/start-a-wordpress-blog/\" style=\"transition: none 0s ease 0s;\">started this blog</a>&nbsp;to help people like him, to master different skills to make their social and personal lives successful.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">The best thing about this blog is the interactive and engaging way in which he writes each of his posts. This blog truly has the power to make you feel different about yourself on a personal and a social level.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">It also offers you a course on how to gain happiness in just 100 days and a free guide on things that shouldn’t bother happy people.&nbsp;</p><p style=\"margin: 0 0 var(--gap-base);\">Not every day is a happy and inspiring day. But even the worst of days can feel meaningful if you have a purpose in life that inspires you to keep going. The blogs mentioned above can help you know what you want and teach you how to achieve them.</p></div><footer style=\"padding-top: var(--space-md);\"><ul class=\"tags\" style=\"margin-bottom: var(--space-xs); color: rgb(79, 88, 101); font-family: GT-America; font-size: 16px;\"><li style=\"display: inline-block; margin: 0 var(--gap-xs) var(--gap-xs) 0;\"><a class=\"btn btn-sm btn-tertiary\" href=\"https://community.thriveglobal.com/tags/inspirational-quotes/\" rel=\"tag\" style=\"display: inline-block; font-weight: var(--font-medium); padding: var(--gap-sm) var(--gap-base); font-size: var(--text-sm); line-height: var(--leading-none); border-radius: 6px; font-family: var(--font-sans); letter-spacing: var(--tracking-tight); --btn-color: var(--color-purple-800); --btn-color-hover: var(--color-purple-600); --btn-color-active: var(--color-purple-700); --btn-color-focus: var(--btn-color-active); --btn-bg: var(--color-purple-50); --btn-bg-hover: var(--color-purple-100); --btn-bg-active: var(--btn-bg-hover); --btn-bg-focus: var(--btn-bg-hover); --btn-bg-focus-active: var(--btn-bg-hover); border: 2px solid var(--btn-border-base) !important; box-shadow: none !important;\">Inspirational Quotes</a></li><li style=\"display: inline-block; margin: 0 var(--gap-xs) var(--gap-xs) 0;\"><a class=\"btn btn-sm btn-tertiary\" href=\"https://community.thriveglobal.com/tags/motivation-tips/\" rel=\"tag\" style=\"display: inline-block; font-weight: var(--font-medium); padding: var(--gap-sm) var(--gap-base); font-size: var(--text-sm); line-height: var(--leading-none); border-radius: 6px; font-family: var(--font-sans); letter-spacing: var(--tracking-tight); --btn-color: var(--color-purple-800); --btn-color-hover: var(--color-purple-600); --btn-color-active: var(--color-purple-700); --btn-color-focus: var(--btn-color-active); --btn-bg: var(--color-purple-50); --btn-bg-hover: var(--color-purple-100); --btn-bg-active: var(--btn-bg-hover); --btn-bg-focus: var(--btn-bg-hover); --btn-bg-focus-active: var(--btn-bg-hover); border: 2px solid var(--btn-border-base) !important; box-shadow: none !important;\">motivation tips</a></li><li style=\"display: inline-block; margin: 0 var(--gap-xs) var(--gap-xs) 0;\"><div><br></div></li></ul></footer>', '[{\"value\":\"motivation\"},{\"value\":\"health\"},{\"value\":\"self-motivation\"}]', '[{\"value\":\"motivation\"},{\"value\":\"health\"},{\"value\":\"self-motivation\"}]', 0, '2023-09-21 13:07:04', '2023-09-21 13:07:04');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `image`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Zara', 'zara', 'images/brands/xbjKX0h2L7R4JSps4pRaGmNE0CCwiv5J0GirxKaD.jpg', 1, '2023-08-18 12:44:20', '2023-09-28 15:07:28'),
(4, 'Molie', 'molie', 'images/brands/mKAsjpkvBwuqX1dYeUF8F8BWEsUHQ6cKCZULWvEn.jpg', 1, '2023-08-18 12:45:06', '2023-08-18 12:45:06');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pro_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `pro_image` varchar(255) DEFAULT NULL,
  `pro_name` varchar(255) DEFAULT NULL,
  `pro_price` varchar(255) DEFAULT NULL,
  `unit_price` varchar(255) DEFAULT NULL,
  `attr_updated_price` varchar(255) DEFAULT NULL,
  `pro_quantity` varchar(255) DEFAULT NULL,
  `pro_color` varchar(255) DEFAULT NULL,
  `pro_size` varchar(255) DEFAULT NULL,
  `pro_description` longtext DEFAULT NULL,
  `user_email` varchar(255) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `pro_id`, `brand_id`, `pro_image`, `pro_name`, `pro_price`, `unit_price`, `attr_updated_price`, `pro_quantity`, `pro_color`, `pro_size`, `pro_description`, `user_email`, `session_id`, `created_at`, `updated_at`) VALUES
(13, 3, 4, 'images/products/XpIqqVVmevmIDrWkqi3686xB1KJdYqcZJ2tdr16r.jpg', 'Black Color shirt for men', '120', '50', '10', '2', 'black', 'medium', 'Black Color shirt for men short description', 'briskbase007@gmail.com', 'iaZWaJgvQP33KDoTEW1LH5G8jxiZlMzFBecEWFqj', '2023-10-04', '2023-10-04');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `highlights` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT '0',
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `meta_keywords`, `meta_description`, `highlights`, `status`, `image`, `created_at`, `updated_at`) VALUES
(2, 'Men\'s Fashion', 'mens-fashion', '[{\"value\":\"men\"},{\"value\":\"fashion\"}]', 'Men Fashion Category Men Fashion Category Men Fashion Category Men Fashion Category Men Fashion Category Men Fashion Category Men Fashion Category', 'featured-category', '1', 'images/categories/pN1c9UOxbgrPKPV38WzR98CICechTRqPh2G8C9kD.jpg', '2023-08-18 12:35:31', '2023-10-02 08:43:12'),
(5, 'Women Fashion', 'women-fashion', NULL, NULL, 'featured-category', '1', 'images/categories/GRorJd7ouZOCDL8FSfwHruVm8WZNLyeqkSTTjGEr.jpg', '2023-08-22 20:13:25', '2023-09-19 17:28:40');

-- --------------------------------------------------------

--
-- Table structure for table `checkouts`
--

CREATE TABLE `checkouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `order_notes` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `checkouts`
--

INSERT INTO `checkouts` (`id`, `user_email`, `first_name`, `last_name`, `phone`, `country`, `city`, `address`, `state`, `zip_code`, `order_notes`, `created_at`, `updated_at`) VALUES
(10, 'briskbase007@gmail.com', 'Raza Ahmad', 'Raza  Ahmad', '12345678', 'usa', 'gojra', 'Chak no. 348 jb Gojra', 'Punjab', NULL, NULL, '2023-10-04', '2023-10-04');

-- --------------------------------------------------------

--
-- Table structure for table `childcategories`
--

CREATE TABLE `childcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `childcategories`
--

INSERT INTO `childcategories` (`id`, `category_id`, `subcategory_id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(2, 2, 2, 'Men\'s Shirts', 'mens-shirts', 1, '2023-08-18 12:43:20', '2023-08-18 12:43:20'),
(5, 5, 5, 'Women Shirt', 'women-shirt', 1, '2023-08-22 20:15:42', '2023-08-22 20:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `post_id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `f_name` varchar(255) NOT NULL,
  `l_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `f_name`, `l_name`, `email`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Ahmad', 'Raza', 'briskbase007@gmail.com', 'payment_process', 'add', '2023-08-17 13:49:07', '2023-08-17 13:49:07');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `coupon_code` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `amount_type` varchar(255) NOT NULL,
  `expiry_date` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `coupon_code`, `amount`, `amount_type`, `expiry_date`, `status`, `created_at`, `updated_at`) VALUES
(1, '12345', '10', 'percentage', '2023-08-25', 1, '2023-08-17 12:17:09', '2023-08-17 12:17:09');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `created_at`, `updated_at`) VALUES
(1, 'Why your Products are so expensive?', 'stupid qu', '2023-08-17 13:30:33', '2023-08-17 13:30:33');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `product_id`, `image`, `created_at`, `updated_at`) VALUES
(2, 2, 'images/products/k9DpYf0MnAextUebhxig1BqDGRGDvLdTzSSnpPBY.jpg', '2023-08-18 13:29:59', '2023-08-18 13:29:59'),
(3, 2, 'images/products/2CXg8wIjqVYpdWmuYxPasWSum3H7HcyMAvv3Wm2K.jpg', '2023-08-18 13:30:00', '2023-08-18 13:30:00'),
(4, 3, 'images/products/fNNEdG5qAKbJqbnnBlmwWPazegFu4zOpAI2seP9V.jpg', '2023-08-18 13:46:30', '2023-08-18 13:46:30'),
(5, 3, 'images/products/bJe4xmTGZj3ZIefSF3Cpm42eIASyMbBZJVzFquWo.jpg', '2023-08-18 13:46:30', '2023-08-18 13:46:30'),
(6, 4, 'images/products/9RRepWwO4EygsjvlB41XFrlm5eORkBQOFLgr7uDW.png', '2023-08-18 13:53:10', '2023-08-18 13:53:10'),
(7, 4, 'images/products/0o2sLhzy8KVrOHgpD7NvYugRzLbyALztIg1vX2UH.png', '2023-08-18 13:53:10', '2023-08-18 13:53:10'),
(8, 5, 'images/products/DqICwoSKDgLMBTd1Mf0VSEbkPuc0dLnWwMP6B0pF.jpg', '2023-08-18 14:20:57', '2023-08-18 14:20:57'),
(9, 6, 'images/products/Fgys8H057AMbikl6FZNfEFk5GLB70GM580VPzEfM.jpg', '2023-08-18 20:41:07', '2023-08-18 20:41:07'),
(10, 6, 'images/products/Q4b8Ib0TAUoWbnMOebBB0BqZB3eSb1qJwoMleZGm.jpg', '2023-08-18 20:41:07', '2023-08-18 20:41:07'),
(11, 7, 'images/products/B79S3HlFh0kPX4LTOeCGxoek27b0abjceXxcM1Tm.jpg', '2023-08-22 20:17:36', '2023-08-22 20:17:36');

-- --------------------------------------------------------

--
-- Table structure for table `homesliders`
--

CREATE TABLE `homesliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homesliders`
--

INSERT INTO `homesliders` (`id`, `title`, `link`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, '10% Sales Off', '#', 'Buy Now', 'images/sliders/SjVKQwf1EIyYTB8QZ9WLBFnFJ5QlGR9BZoFyszkx.jpg', '1', '2023-08-17 11:49:53', '2023-08-17 11:50:17'),
(2, 'All Your Favourite', '#', 'Order Now', 'images/sliders/m4mCcS6NdJG6GVreIEOsUjlbBQGVneTxqrm3C4p2.jpg', '1', '2023-08-17 11:59:23', '2023-08-17 11:59:38');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_05_03_000001_create_customer_columns', 1),
(4, '2019_05_03_000002_create_subscriptions_table', 1),
(5, '2019_05_03_000003_create_subscription_items_table', 1),
(6, '2019_08_19_000000_create_failed_jobs_table', 1),
(7, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(8, '2023_06_11_083346_create_subcategories_table', 1),
(9, '2023_06_11_125729_create_childcategories_table', 1),
(10, '2023_06_16_113734_create_galleries_table', 1),
(11, '2023_06_22_073752_create_pro_attributes_table', 1),
(12, '2023_06_22_132355_create_pro_attributes_options_table', 1),
(13, '2023_07_05_071432_create_coupons_table', 1),
(14, '2023_07_13_103944_create_checkouts_table', 1),
(15, '2023_07_14_112323_create_orders_table', 1),
(16, '2023_07_14_115051_create_order_products_table', 1),
(17, '2023_07_15_042105_create_product_reviews_table', 1),
(18, '2023_07_15_123907_create_contacts_table', 1),
(19, '2023_07_16_044925_create_faqs_table', 1),
(20, '2023_07_17_064119_create_notifications_table', 1),
(21, '2023_08_12_032536_create_admins_table', 1),
(22, '2023_08_13_045005_create_blog_categories_table', 1),
(23, '2023_08_13_100241_create_permission_tables', 1),
(24, '2023_08_16_111700_create_categories_table', 1),
(25, '2023_08_16_112154_create_homesliders_table', 1),
(26, '2023_08_16_112548_create_products_table', 1),
(27, '2023_08_16_113152_create_brands_table', 1),
(28, '2023_08_16_113248_create_carts_table', 1),
(29, '2023_08_16_113343_create_settings_table', 1),
(30, '2023_07_15_144525_create_subscribers_table', 2),
(31, '2023_09_19_144240_create_blog_posts_table', 3),
(32, '2023_09_22_093545_create_comments_table', 4),
(33, '2023_09_25_105141_create_blog_comments_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(4, 'App\\Models\\Admin', 15),
(12, 'App\\Models\\Admin', 14),
(13, 'App\\Models\\Admin', 16),
(14, 'App\\Models\\Admin', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('158dc804-eeba-4f84-a138-88b85d9d0147', 'App\\Notifications\\NewOrderNotification', 'App\\Models\\Admin', 1, '{\"message\":\"A new order has been created.\",\"link\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/orders\",\"sound\":\"admin\\/images\\/notification.mp3\"}', NULL, '2023-08-18 19:47:55', '2023-08-18 19:47:55'),
('22240559-c67d-4221-9ce6-62ccfdf1f7e3', 'App\\Notifications\\NewOrderNotification', 'App\\Models\\Admin', 1, '{\"message\":\"A new order has been created.\",\"link\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/orders\",\"sound\":\"admin\\/images\\/notification.mp3\"}', NULL, '2023-08-17 13:29:11', '2023-08-17 13:29:11'),
('a6449122-9b4b-48e9-898d-51a7d4c915d6', 'App\\Notifications\\NewOrderNotification', 'App\\Models\\Admin', 1, '{\"message\":\"A new order has been created.\",\"link\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/orders\",\"sound\":\"admin\\/images\\/notification.mp3\"}', NULL, '2023-08-17 19:19:57', '2023-08-17 19:19:57'),
('fd1410e7-f80c-44a0-99a7-cb7df9c022ba', 'App\\Notifications\\NewOrderNotification', 'App\\Models\\Admin', 1, '{\"message\":\"A new order has been created.\",\"link\":\"http:\\/\\/127.0.0.1:8000\\/admin\\/orders\",\"sound\":\"admin\\/images\\/notification.mp3\"}', NULL, '2023-08-17 13:07:58', '2023-08-17 13:07:58');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `state` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `order_notes` varchar(255) DEFAULT NULL,
  `order_status` varchar(255) NOT NULL DEFAULT '1',
  `payment_method` varchar(255) NOT NULL,
  `ordered_products` varchar(255) NOT NULL,
  `grand_total` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_email`, `first_name`, `last_name`, `phone`, `country`, `city`, `address`, `state`, `zip_code`, `order_notes`, `order_status`, `payment_method`, `ordered_products`, `grand_total`, `created_at`, `updated_at`) VALUES
(1, 'admin@gmail.com', 'Ahmad', 'Raza', '03499153486', 'pakistan', 'Gojra', 'Chak no. 348 jb Gojra', 'Punjab', '56000', 'deliver me fast', '1', 'card', '', '37.8', '2023-08-17 13:04:42', '2023-08-23 15:33:05'),
(2, 'admin@gmail.com', 'Ahmad', 'Raza', '03499153486', 'pakistan', 'Gojra', 'Chak no. 348 jb Gojra', 'Punjab', '56000', 'deliver me fast', '1', 'card', '', '37.8', '2023-08-17 13:07:54', '2023-08-23 15:35:03'),
(3, 'admin@gmail.com', 'admin', 'Raza', '03431539348', 'pakistan', 'Gojra', 'Gojra Pakistan', 'London', '56000', 'order', '0', 'card', '', '210', '2023-08-17 13:29:11', '2023-08-17 19:23:47'),
(4, 'admin@gmail.com', 'Ahmad', 'Raza', '03431539348', 'pakistan', 'Gojra', 'Gojra Pakistan', 'wads', '56000', 'sds', '1', 'card', '', '42', '2023-08-17 19:19:54', '2023-08-23 15:35:00'),
(5, 'briskbase007@gmail.com', 'John', 'Doe', '03499153486', 'usa', 'Gojra', 'test address', 'test stete', '56000', 'test notes', '1', 'card', '', '59', '2023-08-18 19:47:52', '2023-08-18 19:47:52'),
(6, 'briskbase007@gmail.com', 'Michel', 'Jackson', '03499153486', 'germony', 'Gojra', 'Chak no. 348 jb Gojra', NULL, '56000', 'order notes', '1', 'card', '', '69', '2023-08-18 21:47:57', '2023-08-18 21:47:57'),
(7, 'briskbase007@gmail.com', 'Ahmad', 'Raza', '03431539348', 'india', 'Gojra', 'Gojra Pakistan', 'punjab', '56000', 'dsfsd', '1', 'card', '', '300', '2023-08-23 09:01:06', '2023-08-23 09:01:06'),
(8, 'briskbase007@gmail.com', 'Ahmad', 'Raza', '03431539348', 'uk', 'Gojra', 'Gojra Pakistan', NULL, '56000', NULL, '1', 'card', '', '60', '2023-08-23 15:37:17', '2023-08-23 15:37:17'),
(9, 'briskbase007@gmail.com', 'Ahmad', 'Raza', '03499153486', 'pakistan', 'Gojra', 'Chak no. 348 jb Gojra', NULL, '56000', NULL, '1', 'card', '', '60', '2023-09-19 18:44:26', '2023-09-19 18:44:26');

-- --------------------------------------------------------

--
-- Table structure for table `order_products`
--

CREATE TABLE `order_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `pro_id` bigint(20) UNSIGNED NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `pro_name` varchar(255) NOT NULL,
  `pro_color` varchar(255) DEFAULT NULL,
  `pro_price` varchar(255) NOT NULL,
  `pro_unit_price` varchar(255) NOT NULL,
  `attr_updated_price` varchar(255) NOT NULL,
  `pro_size` varchar(255) DEFAULT NULL,
  `pro_quantity` varchar(255) NOT NULL,
  `pro_image` varchar(255) NOT NULL,
  `pro_description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_products`
--

INSERT INTO `order_products` (`id`, `order_id`, `user_id`, `brand_id`, `pro_id`, `user_email`, `pro_name`, `pro_color`, `pro_price`, `pro_unit_price`, `attr_updated_price`, `pro_size`, `pro_quantity`, `pro_image`, `pro_description`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 1, 'admin@gmail.com', 'sdfvcx', 'red', '42', '32', '10', NULL, '1', 'images/products/0LnE4EfyjLfARJHsy1xcCVb1WxuWgP3fuOpX1LKd.jpg', 'vkug', '2023-08-17 13:07:54', '2023-08-17 13:07:54'),
(2, 3, 1, 1, 1, 'admin@gmail.com', 'sdfvcx', 'red', '210', '32', '10', NULL, '5', 'images/products/0LnE4EfyjLfARJHsy1xcCVb1WxuWgP3fuOpX1LKd.jpg', 'vkug', '2023-08-17 13:29:11', '2023-08-17 13:29:11'),
(3, 4, 1, 1, 1, 'admin@gmail.com', 'sdfvcx', 'red', '42', '32', '10', NULL, '1', 'images/products/0LnE4EfyjLfARJHsy1xcCVb1WxuWgP3fuOpX1LKd.jpg', 'vkug', '2023-08-17 19:19:54', '2023-08-17 19:19:54'),
(4, 5, 2, 3, 3, 'briskbase007@gmail.com', 'Black Color shirt for men', 'black', '59', '49', '20', 'medium', '1', 'images/products/XpIqqVVmevmIDrWkqi3686xB1KJdYqcZJ2tdr16r.jpg', 'Black Color shirt for men short description', '2023-08-18 19:47:52', '2023-08-18 19:47:52'),
(5, 6, 2, 3, 3, 'briskbase007@gmail.com', 'Black Color shirt for men', 'black', '69', '49', '20', 'large', '1', 'images/products/XpIqqVVmevmIDrWkqi3686xB1KJdYqcZJ2tdr16r.jpg', 'Black Color shirt for men short description', '2023-08-18 21:47:57', '2023-08-18 21:47:57'),
(6, 7, 2, 4, 3, 'briskbase007@gmail.com', 'Black Color shirt for men', 'black', '300', '50', '10', 'medium', '5', 'images/products/XpIqqVVmevmIDrWkqi3686xB1KJdYqcZJ2tdr16r.jpg', 'Black Color shirt for men short description', '2023-08-23 09:01:06', '2023-08-23 09:01:06'),
(7, 8, 2, 4, 2, 'briskbase007@gmail.com', 'Red Color men Shirt', 'red', '60', '40', '20', 'large', '1', 'images/products/nYgU4DlCzfxiWKZ9LjuX11K2dy89UYt9pI2hzxkT.jpg', 'Red Color Shirt for men  Short Description', '2023-08-23 15:37:18', '2023-08-23 15:37:18'),
(8, 9, 2, 4, 3, 'briskbase007@gmail.com', 'Black Color shirt for men', 'black', '60', '50', '10', 'medium', '1', 'images/products/XpIqqVVmevmIDrWkqi3686xB1KJdYqcZJ2tdr16r.jpg', 'Black Color shirt for men short description', '2023-09-19 18:44:26', '2023-09-19 18:44:26');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `group_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `group_name`, `created_at`, `updated_at`) VALUES
(17, 'add.inventory_category', 'admin', 'inventory_category', '2023-08-21 17:13:56', '2023-08-21 17:13:56'),
(18, 'edit.inventory_category', 'admin', 'inventory_category', '2023-08-21 17:14:08', '2023-08-21 17:14:08'),
(19, 'delete.inventory_category', 'admin', 'inventory_category', '2023-08-21 17:14:20', '2023-08-21 17:14:20'),
(20, 'menu.inventory_category', 'admin', 'inventory_category', '2023-08-21 17:14:55', '2023-08-21 17:14:55'),
(21, 'add.brands', 'admin', 'brands', '2023-08-21 17:15:22', '2023-08-21 17:15:22'),
(22, 'edit.brands', 'admin', 'brands', '2023-08-21 17:15:37', '2023-08-21 17:15:37'),
(23, 'delete.brands', 'admin', 'brands', '2023-08-21 17:15:51', '2023-08-21 17:15:51'),
(24, 'menu.brands', 'admin', 'brands', '2023-08-21 17:16:06', '2023-08-21 17:16:06'),
(25, 'add.blogs', 'admin', 'blogs', '2023-08-21 17:16:31', '2023-08-21 17:16:31'),
(26, 'edit.blogs', 'admin', 'blogs', '2023-08-21 17:16:44', '2023-08-21 17:16:44'),
(27, 'delete.blogs', 'admin', 'blogs', '2023-08-21 17:16:59', '2023-08-21 17:16:59'),
(28, 'menu.blogs', 'admin', 'blogs', '2023-08-21 17:17:11', '2023-08-21 17:17:11'),
(29, 'add.system_admins', 'admin', 'system_admins', '2023-08-21 17:17:47', '2023-08-21 17:17:47'),
(30, 'edit.system_admins', 'admin', 'system_admins', '2023-08-21 17:17:59', '2023-08-21 17:17:59'),
(31, 'delete.system_admins', 'admin', 'system_admins', '2023-08-21 17:18:12', '2023-08-21 17:18:12'),
(32, 'menu.system_admins', 'admin', 'system_admins', '2023-08-21 17:18:26', '2023-08-21 18:45:17'),
(33, 'add.products', 'admin', 'products', '2023-08-21 17:33:45', '2023-08-21 17:33:45'),
(34, 'delete.products', 'admin', 'products', '2023-08-21 17:33:58', '2023-08-21 17:33:58'),
(35, 'edit.products', 'admin', 'products', '2023-08-21 17:34:10', '2023-08-21 17:34:10'),
(36, 'menu.products', 'admin', 'products', '2023-08-21 17:34:27', '2023-08-21 17:34:27'),
(37, 'menu.manage_site', 'admin', 'manage_site', '2023-08-21 17:34:56', '2023-08-21 17:34:56'),
(38, 'menu.manage_orders', 'admin', 'manage_orders', '2023-08-21 17:35:31', '2023-08-21 17:35:31'),
(39, 'delete.manage_orders', 'admin', 'manage_orders', '2023-08-21 17:35:54', '2023-08-21 17:35:54'),
(40, 'menu.customer_list', 'admin', 'customer_list', '2023-08-21 17:36:27', '2023-08-21 17:36:27'),
(41, 'menu.customer_reviews', 'admin', 'customer_reviews', '2023-08-21 17:36:55', '2023-08-21 17:36:55'),
(42, 'menu.faqs', 'admin', 'faqs', '2023-08-21 17:37:10', '2023-08-21 17:37:10'),
(43, 'menu.user_quries', 'admin', 'user_quries', '2023-08-21 17:37:26', '2023-08-21 17:37:26'),
(44, 'menu.subscribers', 'admin', 'subscribers_list', '2023-08-21 17:37:48', '2023-08-21 17:37:48'),
(45, 'menu.roles_permissions', 'admin', 'roles_permissions', '2023-08-21 17:38:10', '2023-08-21 17:38:10');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED NOT NULL,
  `childcategory_id` bigint(20) DEFAULT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `front_image` varchar(255) NOT NULL,
  `back_image` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `current_price` decimal(65,0) DEFAULT NULL,
  `previous_price` varchar(255) DEFAULT NULL,
  `stock` varchar(255) DEFAULT NULL,
  `highlights` varchar(255) DEFAULT NULL,
  `product_tags` varchar(255) DEFAULT NULL,
  `sku` varchar(255) NOT NULL,
  `short_description` longtext DEFAULT NULL,
  `long_description` longtext DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `meta_description` longtext DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `childcategory_id`, `brand_id`, `front_image`, `back_image`, `name`, `slug`, `current_price`, `previous_price`, `stock`, `highlights`, `product_tags`, `sku`, `short_description`, `long_description`, `meta_keywords`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(2, 2, 2, 2, 4, 'images/products/nYgU4DlCzfxiWKZ9LjuX11K2dy89UYt9pI2hzxkT.jpg', 'images/products/56XA1cPRxQsrsQWPSQ225O1FfgGSRzYK423NT0lF.jpg', 'Red Color men Shirt', 'red-color-men-shirt', '40', '59', '10', 'new-arrival', '[{\"value\":\"red\"},{\"value\":\"mens\"},{\"value\":\"shirt\"}]', '123', 'Red Color Shirt for men  Short Description', '<p>Red Color Shirt for men long Description<br></p>', '[{\"value\":\"red\"},{\"value\":\"men\"},{\"value\":\"shirt\"}]', 'Red Color Shirt for men Red Color Shirt for men Red Color Shirt for men Red Color Shirt for men Red Color Shirt for men Red Color Shirt for men', 1, '2023-08-18 13:29:59', '2023-08-22 17:18:08'),
(3, 2, 2, 2, 4, 'images/products/XpIqqVVmevmIDrWkqi3686xB1KJdYqcZJ2tdr16r.jpg', 'images/products/BgH4UAhW76Vp728NuwLC3CmrKlpig01j6ywPDs0F.jpg', 'Black Color shirt for men', 'black-color-shirt-for-men', '50', '69', '10', 'featured-product', '[{\"value\":\"black\"},{\"value\":\"shirt\"}]', '12', 'Black Color shirt for men short description', '<p>Black Color shirt for men long description<br></p>', '[{\"value\":\"black\"},{\"value\":\"shirt\"}]', 'Black Color shirt for men short description Black Color shirt for men short description Black Color shirt for men short description', 1, '2023-08-18 13:46:30', '2023-08-22 20:12:08'),
(7, 5, 5, 5, 2, 'images/products/btcjrNfURGgWha3kpPP6fdc9G80h0XQSOZoYJFej.jpg', 'images/products/hVMgPsHRwXC29fhSdmA2pXhxE4kVRu4h7nEVMRsW.jpg', 'Yellow Color Women Shirt', 'yellow-color-women-shirt', '100', '120', '12', 'best-product', NULL, '1234332', NULL, NULL, NULL, NULL, 1, '2023-08-22 20:17:36', '2023-08-22 21:55:56');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `comments` longtext DEFAULT NULL,
  `star_rating` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `name`, `email`, `status`, `comments`, `star_rating`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ahmad Raza', 'engr.ahmadraza348@gmail.com', 1, 'gt', 4, '2023-08-17 13:29:47', '2023-08-17 13:29:47');

-- --------------------------------------------------------

--
-- Table structure for table `pro_attributes`
--

CREATE TABLE `pro_attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pro_attributes`
--

INSERT INTO `pro_attributes` (`id`, `name`, `product_id`, `created_at`, `updated_at`) VALUES
(2, 'color', '2', '2023-08-18 13:30:13', '2023-08-18 13:30:13'),
(3, 'size', '2', '2023-08-18 13:30:18', '2023-08-18 13:30:18'),
(4, 'color', '3', '2023-08-18 13:46:44', '2023-08-18 13:46:44'),
(5, 'size', '3', '2023-08-18 13:46:52', '2023-08-18 13:46:52'),
(12, 'color', '7', '2023-08-22 20:19:48', '2023-08-22 20:19:48'),
(13, 'size', '7', '2023-08-22 20:19:54', '2023-08-22 20:19:54');

-- --------------------------------------------------------

--
-- Table structure for table `pro_attributes_options`
--

CREATE TABLE `pro_attributes_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `stock` varchar(255) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pro_attributes_options`
--

INSERT INTO `pro_attributes_options` (`id`, `attribute_id`, `product_id`, `name`, `stock`, `price`, `created_at`, `updated_at`) VALUES
(2, 2, 2, 'red', '10', NULL, '2023-08-18 13:30:32', '2023-08-18 13:30:32'),
(3, 3, 2, 'small', '10', NULL, '2023-08-18 13:30:49', '2023-08-18 13:30:49'),
(4, 3, 2, 'medium', '10', 10, '2023-08-18 13:31:02', '2023-08-18 13:31:02'),
(5, 3, 2, 'large', '10', 20, '2023-08-18 13:31:16', '2023-08-18 13:31:16'),
(6, 4, 3, 'black', '10', NULL, '2023-08-18 13:47:02', '2023-08-18 13:47:02'),
(7, 5, 3, 'small', '10', NULL, '2023-08-18 13:47:12', '2023-08-18 13:47:12'),
(8, 5, 3, 'medium', '10', 10, '2023-08-18 13:47:25', '2023-08-18 13:47:25'),
(20, 12, 7, 'yellow', '12', NULL, '2023-08-22 20:20:06', '2023-08-22 20:20:06'),
(21, 13, 7, 'small', '12', NULL, '2023-08-22 20:20:16', '2023-08-22 20:20:16'),
(22, 13, 7, 'large', '12', 10, '2023-08-22 20:20:27', '2023-08-22 20:20:27');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(4, 'manager', 'admin', '2023-08-19 16:39:01', '2023-08-19 16:39:01'),
(12, 'admin', 'admin', '2023-08-21 15:56:41', '2023-08-21 15:56:41'),
(13, 'analyzer', 'admin', '2023-08-21 17:03:08', '2023-08-21 17:03:08'),
(14, 'super admin', 'admin', '2023-08-21 17:39:13', '2023-08-21 17:39:13');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 10),
(17, 4),
(17, 12),
(17, 14),
(18, 4),
(18, 12),
(18, 14),
(19, 4),
(19, 12),
(19, 14),
(20, 4),
(20, 12),
(20, 13),
(20, 14),
(21, 4),
(21, 12),
(21, 14),
(22, 4),
(22, 12),
(22, 14),
(23, 4),
(23, 12),
(23, 14),
(24, 4),
(24, 12),
(24, 13),
(24, 14),
(25, 4),
(25, 12),
(25, 14),
(26, 4),
(26, 12),
(26, 14),
(27, 4),
(27, 12),
(27, 14),
(28, 4),
(28, 12),
(28, 13),
(28, 14),
(29, 14),
(30, 14),
(31, 14),
(32, 14),
(33, 4),
(33, 12),
(33, 14),
(34, 4),
(34, 12),
(34, 14),
(35, 4),
(35, 12),
(35, 14),
(36, 4),
(36, 12),
(36, 13),
(36, 14),
(37, 4),
(37, 12),
(37, 13),
(37, 14),
(38, 12),
(38, 13),
(38, 14),
(39, 4),
(39, 12),
(39, 14),
(40, 4),
(40, 12),
(40, 13),
(40, 14),
(41, 4),
(41, 12),
(41, 13),
(41, 14),
(42, 4),
(42, 12),
(42, 13),
(42, 14),
(43, 4),
(43, 12),
(43, 13),
(43, 14),
(44, 4),
(44, 12),
(44, 13),
(44, 14),
(45, 14);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `fax` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `linked_in` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `pintrest` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `logo`, `address`, `phone`, `fax`, `email`, `facebook`, `instagram`, `linked_in`, `twitter`, `pintrest`, `created_at`, `updated_at`) VALUES
(1, 'images/HACFm5CQVv6Gzk760XlDjCb3iF23NF8lJTrmpgZ7.png', 'Gojra Pakistan', '03499153486', '002 63695 24624', 'engr.ahmadraza348@gmail.com', 'https://www.facebook.com', 'https://www.instagram.com', 'https://www.linkedin.com', 'https://www.twitter.com', 'https://www.pintrest.com', '2023-08-17 12:11:46', '2023-08-17 12:11:46');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(2, 2, 'Men\'s Clothes', 'mens-clothes', 1, '2023-08-18 12:42:35', '2023-08-18 12:42:35'),
(5, 5, 'Women Clothes', 'women-clothes', 1, '2023-08-22 20:14:52', '2023-08-22 20:14:52');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `created_at`, `updated_at`) VALUES
(1, 'engr.ahmadraza348@gmail.com', '2023-08-17 13:49:51', '2023-08-17 13:49:51');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `stripe_id` varchar(255) NOT NULL,
  `stripe_status` varchar(255) NOT NULL,
  `stripe_price` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscription_items`
--

CREATE TABLE `subscription_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subscription_id` bigint(20) UNSIGNED NOT NULL,
  `stripe_id` varchar(255) NOT NULL,
  `stripe_product` varchar(255) NOT NULL,
  `stripe_price` varchar(255) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `usertype` varchar(255) NOT NULL DEFAULT 'user',
  `phone` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stripe_id` varchar(255) DEFAULT NULL,
  `pm_type` varchar(255) DEFAULT NULL,
  `pm_last_four` varchar(4) DEFAULT NULL,
  `trial_ends_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `usertype`, `phone`, `gender`, `image`, `remember_token`, `created_at`, `updated_at`, `stripe_id`, `pm_type`, `pm_last_four`, `trial_ends_at`) VALUES
(1, 'Ahmad Raza', 'admin@gmail.com', '2022-11-29 12:00:55', '$2y$10$YyZqJ15VN34hnbxi0fvbU.QKsm/pljzRcsrTUvFD0hBnW16ghBW66', 'admin', '03431539348', 'male', '1692275407.image.jpg', '2DurhGpOxgYx5y27czzu5LqHMu7J9LZZNuL16az6sInXIggnaTT9vyhUYPnj', '2023-02-08 08:00:00', '2023-08-17 19:30:33', NULL, NULL, NULL, NULL),
(2, 'User', 'briskbase007@gmail.com', '2023-08-02 12:14:13', '$2y$10$GHpriYh5RL2XFX5h1rBVjOfz5LjWcqUvfxJCEyYMhjYCoOZ9gN246', 'user', '03431539348', 'male', '1692360972.image.jpg', 'UA7MMoedcH867iqhCQP1xy6i6489sLlje1uCHHY8WVYYOy742fqVmv30SA3H', '2023-08-17 19:59:10', '2023-08-18 19:16:12', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `checkouts`
--
ALTER TABLE `checkouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `childcategories`
--
ALTER TABLE `childcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homesliders`
--
ALTER TABLE `homesliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_products`
--
ALTER TABLE `order_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pro_attributes`
--
ALTER TABLE `pro_attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pro_attributes_options`
--
ALTER TABLE `pro_attributes_options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscriptions_stripe_id_unique` (`stripe_id`),
  ADD KEY `subscriptions_user_id_stripe_status_index` (`user_id`,`stripe_status`);

--
-- Indexes for table `subscription_items`
--
ALTER TABLE `subscription_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscription_items_subscription_id_stripe_price_unique` (`subscription_id`,`stripe_price`),
  ADD UNIQUE KEY `subscription_items_stripe_id_unique` (`stripe_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_stripe_id_index` (`stripe_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `checkouts`
--
ALTER TABLE `checkouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `childcategories`
--
ALTER TABLE `childcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `homesliders`
--
ALTER TABLE `homesliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_products`
--
ALTER TABLE `order_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pro_attributes`
--
ALTER TABLE `pro_attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pro_attributes_options`
--
ALTER TABLE `pro_attributes_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscription_items`
--
ALTER TABLE `subscription_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
