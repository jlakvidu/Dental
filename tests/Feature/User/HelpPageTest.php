<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelpPageTest extends TestCase
{
    /**
     * Test that the help page renders successfully.
     */
    public function testHelpPageRendersSuccessfully()
    {
        // Send a GET request to the help page
        $response = $this->get(route('user.help.index'));

        // Assert the page contains the hero section
        $response->assertSee('Help & Support Center');
        $response->assertSee('Welcome to our support hub. Find answers to common questions or reach out to our support team.');
    }

    /**
     * Test that the quick links section is present.
     */
    public function testQuickLinksSectionIsPresent()
    {
        // Send a GET request to the help page
        $response = $this->get(route('user.help.index'));

        // Assert the quick links section contains expected links
        $response->assertSee('Appointments');
        $response->assertSee('Medical Records');
        $response->assertSee('Billing & Payments');
        $response->assertSee('Account Settings');
    }

    /**
     * Test that the FAQ section is present.
     */
    public function testFaqSectionIsPresent()
    {
        // Send a GET request to the help page
        $response = $this->get(route('user.help.index'));

        // Assert the FAQ section contains expected questions
        $response->assertSee('How do I book an appointment?');
        $response->assertSee('How can I view my medical history?');
        $response->assertSee('How do I update my personal information?');
        $response->assertSee('How do I pay my invoice?');
        $response->assertSee('How do I reschedule or cancel an appointment?');
    }

    /**
     * Test that the contact section is present.
     */
    public function testContactSectionIsPresent()
    {
        // Send a GET request to the help page
        $response = $this->get(route('user.help.index'));

        // Assert the contact section contains expected information
        $response->assertSee('Email Support');
        $response->assertSee('Phone Support');
        $response->assertSee('Visit Us');
        $response->assertSee('Chat');
    }

    /**
     * Test that the knowledge base section is present.
     */
    public function testKnowledgeBaseSectionIsPresent()
    {
        // Send a GET request to the help page
        $response = $this->get(route('user.help.index'));

        // Assert the knowledge base section contains expected articles
        $response->assertSee('Patient Portal Guide');
        $response->assertSee('Insurance Coverage Information');
        $response->assertSee('Preparing for Your Dental Visit');
    }
}
