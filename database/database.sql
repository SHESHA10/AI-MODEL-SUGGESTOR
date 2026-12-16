-- ============================================
-- AI Model Suggestor - Database Schema
-- Import this file in phpMyAdmin (XAMPP)
-- ============================================

CREATE DATABASE IF NOT EXISTS ai_model_suggestor;
USE ai_model_suggestor;

DROP TABLE IF EXISTS models;

CREATE TABLE models (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    provider VARCHAR(100) NOT NULL,
    task VARCHAR(50) NOT NULL,          -- Coding, Writing, Image, Chat, Data Analysis
    budget VARCHAR(20) NOT NULL,        -- Free, Low, Medium, High
    speed VARCHAR(20) NOT NULL,         -- Fast, Medium, Slow
    open_source VARCHAR(3) NOT NULL,    -- Yes, No
    accuracy_score INT NOT NULL,        -- 1 to 100
    speed_score INT NOT NULL,           -- 1 to 100
    cost_per_1k_tokens VARCHAR(30) NOT NULL,
    context_window VARCHAR(30) NOT NULL,
    description TEXT NOT NULL,
    best_for TEXT NOT NULL,
    votes INT DEFAULT 0,
    logo_letter VARCHAR(5) NOT NULL
);

-- ============================================
-- Seed Data
-- ============================================
INSERT INTO models
(name, provider, task, budget, speed, open_source, accuracy_score, speed_score, cost_per_1k_tokens, context_window, description, best_for, votes, logo_letter)
VALUES
('CodeLlama 70B', 'Meta', 'Coding', 'Free', 'Fast', 'Yes', 82, 78, '$0.00 (self-hosted)', '100K tokens',
 'An open-source model fine-tuned specifically for code generation, completion, and debugging tasks.',
 'Free local coding assistants, offline development environments', 342, 'C'),

('GPT-4o Mini', 'OpenAI', 'Coding', 'Low', 'Fast', 'No', 88, 90, '$0.15 / 1M tokens', '128K tokens',
 'A lightweight, fast, and affordable model great for everyday coding help and quick iterations.',
 'Budget-friendly coding assistants and rapid prototyping', 512, 'G'),

('Claude Sonnet 4.6', 'Anthropic', 'Coding', 'Medium', 'Fast', 'No', 96, 85, '$3.00 / 1M tokens', '200K tokens',
 'A high-accuracy model balancing strong reasoning with fast responses, excellent for full-stack coding tasks.',
 'Professional software development, code review, refactoring', 678, 'A'),

('DeepSeek Coder V2', 'DeepSeek', 'Coding', 'Free', 'Fast', 'Yes', 85, 80, '$0.00 (self-hosted)', '128K tokens',
 'An open-source coding specialist model with strong performance on programming benchmarks.',
 'Open-source developers wanting high coding accuracy for free', 401, 'D'),

('GPT-4o', 'OpenAI', 'Writing', 'Medium', 'Medium', 'No', 93, 70, '$5.00 / 1M tokens', '128K tokens',
 'A versatile flagship model well suited to long-form writing, editing, and creative tasks.',
 'Blog posts, marketing copy, storytelling', 589, 'G'),

('Llama 3.1 8B', 'Meta', 'Writing', 'Free', 'Fast', 'Yes', 74, 88, '$0.00 (self-hosted)', '128K tokens',
 'A small, efficient open-source model that runs on modest hardware while handling general writing tasks well.',
 'Lightweight local writing assistants', 298, 'L'),

('Claude Haiku 4.5', 'Anthropic', 'Writing', 'Low', 'Fast', 'No', 84, 95, '$0.80 / 1M tokens', '200K tokens',
 'An extremely fast and cost-effective model ideal for high-volume writing and chat tasks.',
 'Chatbots, quick drafts, customer support replies', 445, 'A'),

('Stable Diffusion XL', 'Stability AI', 'Image', 'Free', 'Medium', 'Yes', 80, 65, '$0.00 (self-hosted)', 'N/A',
 'An open-source image generation model widely used for art, design mockups, and creative visuals.',
 'Free local image generation, artists, hobbyists', 512, 'S'),

('DALL-E 3', 'OpenAI', 'Image', 'Medium', 'Medium', 'No', 90, 60, '$0.04 / image', 'N/A',
 'A high-quality commercial image generator known for accurate prompt-following and detail.',
 'Marketing visuals, product mockups, illustrations', 467, 'D'),

('Midjourney V6', 'Midjourney', 'Image', 'Medium', 'Slow', 'No', 95, 50, '$10/month subscription', 'N/A',
 'Widely regarded as producing the most artistic and visually striking AI generated images.',
 'High-end creative art, concept design', 623, 'M'),

('Mistral 7B', 'Mistral AI', 'Chat', 'Free', 'Fast', 'Yes', 76, 92, '$0.00 (self-hosted)', '32K tokens',
 'A compact, efficient open-source chat model that performs well relative to its small size.',
 'Lightweight chatbots, edge devices, low-cost deployment', 356, 'M'),

('Gemini 1.5 Flash', 'Google', 'Chat', 'Free', 'Fast', 'No', 83, 93, 'Free tier available', '1M tokens',
 'A fast, free-tier friendly model from Google with a massive context window.',
 'Free chatbots, document Q&A, quick queries', 501, 'G'),

('GPT-3.5 Turbo', 'OpenAI', 'Chat', 'Low', 'Fast', 'No', 79, 91, '$0.50 / 1M tokens', '16K tokens',
 'A reliable, low-cost conversational model still widely used for general chat applications.',
 'General purpose chatbots on a budget', 389, 'G'),

('Claude Opus 4.8', 'Anthropic', 'Data Analysis', 'High', 'Medium', 'No', 98, 60, '$15.00 / 1M tokens', '200K tokens',
 'A top-tier reasoning model excellent for complex data analysis, math, and multi-step problems.',
 'Enterprise analytics, research, complex reasoning tasks', 412, 'A'),

('Llama 3.1 405B', 'Meta', 'Data Analysis', 'Free', 'Slow', 'Yes', 91, 45, '$0.00 (self-hosted)', '128K tokens',
 'A massive open-source model with reasoning capability approaching top commercial models.',
 'Self-hosted enterprise data analysis without licensing costs', 334, 'L'),

('Phi-3 Mini', 'Microsoft', 'Data Analysis', 'Free', 'Fast', 'Yes', 70, 90, '$0.00 (self-hosted)', '4K tokens',
 'A tiny open-source model that punches above its weight for basic analysis on limited hardware.',
 'On-device analysis, low-resource environments', 210, 'P');
