<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogTag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogSampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample tags first
        $tags = [
            ['name' => 'Civil Engineering', 'slug' => 'civil-engineering', 'color' => '#007bff'],
            ['name' => 'Construction', 'slug' => 'construction', 'color' => '#28a745'],
            ['name' => 'Career Tips', 'slug' => 'career-tips', 'color' => '#ffc107'],
            ['name' => 'Technology', 'slug' => 'technology', 'color' => '#dc3545'],
            ['name' => 'Infrastructure', 'slug' => 'infrastructure', 'color' => '#6f42c1'],
            ['name' => 'Architecture', 'slug' => 'architecture', 'color' => '#fd7e14'],
            ['name' => 'Project Management', 'slug' => 'project-management', 'color' => '#20c997'],
            ['name' => 'Sustainability', 'slug' => 'sustainability', 'color' => '#17a2b8'],
        ];

        foreach ($tags as $tag) {
            BlogTag::firstOrCreate($tag);
        }

        // Create sample blog posts
        $blogs = [
            [
                'title' => 'Top 10 Emerging Trends in Civil Engineering for 2024',
                'slug' => 'top-10-emerging-trends-civil-engineering-2024',
                'excerpt' => 'Discover the latest innovations and technologies shaping the future of civil engineering and construction industry.',
                'content' => $this->generateBlogContent1(),
                'author_name' => 'Dr. Rajesh Kumar',
                'author_email' => 'rajesh.kumar@worldmakers.in',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(5),
                'tags' => ['Civil Engineering', 'Technology', 'Infrastructure'],
            ],
            [
                'title' => 'How to Build a Successful Career in Construction Management',
                'slug' => 'successful-career-construction-management',
                'excerpt' => 'Essential skills, qualifications, and career pathways for aspiring construction managers in the modern industry.',
                'content' => $this->generateBlogContent2(),
                'author_name' => 'Priya Sharma',
                'author_email' => 'priya.sharma@worldmakers.in',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(3),
                'tags' => ['Career Tips', 'Construction', 'Project Management'],
            ],
            [
                'title' => 'Sustainable Building Practices: Green Construction Guide',
                'slug' => 'sustainable-building-practices-green-construction',
                'excerpt' => 'Learn about eco-friendly construction methods and sustainable building materials that are revolutionizing the industry.',
                'content' => $this->generateBlogContent3(),
                'author_name' => 'Amit Patel',
                'author_email' => 'amit.patel@worldmakers.in',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(7),
                'tags' => ['Sustainability', 'Construction', 'Architecture'],
            ],
            [
                'title' => 'The Role of Technology in Modern Infrastructure Development',
                'slug' => 'technology-modern-infrastructure-development',
                'excerpt' => 'Exploring how digital technologies like IoT, AI, and BIM are transforming infrastructure projects worldwide.',
                'content' => $this->generateBlogContent4(),
                'author_name' => 'Dr. Sunita Reddy',
                'author_email' => 'sunita.reddy@worldmakers.in',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(1),
                'tags' => ['Technology', 'Infrastructure', 'Civil Engineering'],
            ],
        ];

        foreach ($blogs as $blogData) {
            // Extract tags from blog data
            $tagNames = $blogData['tags'];
            unset($blogData['tags']);

            // Create blog post
            $blog = Blog::create($blogData);

            // Attach tags
            foreach ($tagNames as $tagName) {
                $tag = BlogTag::where('name', $tagName)->first();
                if ($tag) {
                    $blog->tags()->attach($tag->id);
                }
            }
        }

        $this->command->info('Sample blog data created successfully!');
        $this->command->info('Created ' . count($blogs) . ' blog posts with tags.');
    }

    private function generateBlogContent1(): string
    {
        return '<h2>Introduction</h2>
        <p>The civil engineering industry is undergoing a remarkable transformation in 2024, driven by technological advancements, sustainability concerns, and innovative construction methods. As we navigate through an era of rapid urbanization and environmental challenges, civil engineers are at the forefront of creating solutions that will shape our future cities and infrastructure.</p>
        
        <h2>1. Building Information Modeling (BIM) Evolution</h2>
        <p>BIM continues to revolutionize how we design, construct, and manage buildings. In 2024, we\'re seeing advanced BIM implementations that incorporate artificial intelligence and machine learning for predictive analysis and optimization. These systems can now predict potential construction issues before they occur, saving millions in project costs.</p>
        <p>The integration of BIM with IoT sensors allows for real-time monitoring of building performance, enabling predictive maintenance and energy optimization throughout the building\'s lifecycle.</p>
        
        <h2>2. Sustainable and Green Construction</h2>
        <p>Sustainability is no longer optional in civil engineering. New regulations and environmental concerns are pushing the industry toward green construction practices. This includes the use of recycled materials, low-carbon concrete, and energy-efficient building designs.</p>
        <p>Green roofs, solar panel integration, and rainwater harvesting systems are becoming standard features in modern construction projects, contributing to LEED certification and reduced environmental impact.</p>
        
        <h2>3. Modular and Prefabricated Construction</h2>
        <p>The shift toward modular construction is accelerating in 2024. Prefabricated components manufactured in controlled environments offer better quality control, reduced construction time, and minimal on-site waste. This approach is particularly valuable for urban projects where space and time constraints are significant challenges.</p>
        
        <h2>4. Smart Materials and Self-Healing Concrete</h2>
        <p>Research in smart materials is yielding groundbreaking results. Self-healing concrete, which can repair its own cracks using embedded bacteria or microcapsules, is moving from laboratory to real-world applications. These materials can significantly extend the lifespan of structures while reducing maintenance costs.</p>
        
        <h2>5. Digital Twins and Predictive Maintenance</h2>
        <p>Digital twin technology is becoming increasingly sophisticated, allowing engineers to create virtual replicas of physical structures. These digital models enable real-time monitoring, predictive maintenance, and simulation of various scenarios to optimize performance and prevent failures.</p>
        
        <h2>Conclusion</h2>
        <p>The civil engineering industry in 2024 is characterized by innovation, sustainability, and digital transformation. Engineers who embrace these trends and continuously update their skills will be well-positioned to lead the industry into a more efficient and sustainable future.</p>';
    }

    private function generateBlogContent2(): string
    {
        return '<h2>Understanding Construction Management</h2>
        <p>Construction management is a dynamic field that combines engineering principles with business acumen and leadership skills. As a construction manager, you\'ll be responsible for overseeing projects from conception to completion, ensuring that they are completed on time, within budget, and to the required quality standards.</p>
        
        <h2>Essential Educational Background</h2>
        <p>To build a successful career in construction management, a strong educational foundation is crucial. Most professionals in this field hold a bachelor\'s degree in civil engineering, construction management, or a related field. Advanced degrees can provide additional opportunities for career advancement and specialization.</p>
        <p>Certifications such as PMP (Project Management Professional), CCM (Certified Construction Manager), or LEED accreditation can significantly enhance your credentials and marketability.</p>
        
        <h2>Key Skills for Success</h2>
        <p><strong>Technical Skills:</strong> Understanding of construction methods, materials, and technologies is fundamental. Proficiency in project management software, BIM tools, and scheduling systems is essential in today\'s digital construction environment.</p>
        <p><strong>Leadership and Communication:</strong> Construction managers must effectively coordinate diverse teams, including architects, engineers, subcontractors, and clients. Strong communication skills are vital for resolving conflicts and ensuring smooth project execution.</p>
        <p><strong>Financial Management:</strong> Budget management, cost estimation, and financial planning are critical skills. Construction managers must understand project financing, cash flow management, and cost control strategies.</p>
        
        <h2>Career Progression Path</h2>
        <p>Typically, careers in construction management begin with entry-level positions such as project engineer or assistant project manager. With experience, professionals can advance to project manager, program manager, and eventually executive positions like director of construction or vice president of operations.</p>
        <p>Specialization in areas like sustainable construction, infrastructure projects, or commercial development can open additional career opportunities.</p>
        
        <h2>Industry Outlook and Opportunities</h2>
        <p>The construction industry is experiencing robust growth globally, driven by infrastructure development, urbanization, and the need for sustainable building solutions. The Bureau of Labor Statistics projects steady growth in construction management positions over the next decade.</p>
        <p>Emerging areas like green construction, smart buildings, and infrastructure modernization present exciting opportunities for construction managers with specialized knowledge.</p>
        
        <h2>Conclusion</h2>
        <p>Building a successful career in construction management requires a combination of education, skills development, and practical experience. By staying current with industry trends and continuously improving your capabilities, you can build a rewarding career in this dynamic field.</p>';
    }

    private function generateBlogContent3(): string
    {
        return '<h2>The Importance of Sustainable Construction</h2>
        <p>As climate change concerns intensify and natural resources become increasingly scarce, the construction industry is embracing sustainable practices more than ever before. Sustainable construction not only helps protect our environment but also offers long-term economic benefits and creates healthier living spaces.</p>
        
        <h2>Green Building Materials</h2>
        <p>The choice of materials plays a crucial role in sustainable construction. Traditional materials are being replaced or supplemented with eco-friendly alternatives:</p>
        <ul>
            <li><strong>Recycled Steel:</strong> Using recycled steel reduces energy consumption by up to 75% compared to new steel production.</li>
            <li><strong>Bamboo:</strong> This rapidly renewable resource is stronger than many hardwoods and can be harvested in just 3-5 years.</li>
            <li><strong>Low-Carbon Concrete:</strong> New concrete formulations reduce carbon emissions by incorporating fly ash, slag, or other industrial byproducts.</li>
            <li><strong>Recycled Plastic:</strong> Plastic waste is being transformed into building materials, reducing landfill waste and resource extraction.</li>
        </ul>
        
        <h2>Energy-Efficient Design Strategies</h2>
        <p>Passive design strategies are fundamental to sustainable construction. These approaches maximize natural resources while minimizing energy consumption:</p>
        <p><strong>Natural Lighting:</strong> Strategic placement of windows, skylights, and light wells reduces the need for artificial lighting. Advanced glazing technologies can optimize natural light while minimizing heat gain.</p>
        <p><strong>Natural Ventilation:</strong> Careful building orientation and design promote natural airflow, reducing the need for mechanical cooling systems.</p>
        <p><strong>Solar Design:</strong> Passive solar heating and cooling strategies can dramatically reduce energy consumption for temperature control.</p>
        
        <h2>Water Conservation Systems</h2>
        <p>Water scarcity is a growing global concern, making water conservation a critical aspect of sustainable construction:</p>
        <p><strong>Rainwater Harvesting:</strong> Collection and storage systems capture rainwater for non-potable uses like irrigation and toilet flushing.</p>
        <p><strong>Greywater Recycling:</strong> Systems that treat and reuse water from showers, sinks, and washing machines can reduce water consumption by up to 50%.</p>
        <p><strong>Low-Flow Fixtures:</strong> Modern plumbing fixtures can reduce water consumption by 20-30% without compromising performance.</p>
        
        <h2>Renewable Energy Integration</h2>
        <p>Sustainable buildings increasingly incorporate renewable energy systems to reduce reliance on fossil fuels:</p>
        <p><strong>Solar Panels:</strong> Photovoltaic systems can generate electricity for building operations, with excess power often fed back into the grid.</p>
        <p><strong>Geothermal Systems:</strong> Ground-source heat pumps provide highly efficient heating and cooling by leveraging stable underground temperatures.</p>
        <p><strong>Wind Power:</strong> Small-scale wind turbines can supplement energy needs in suitable locations.</p>
        
        <h2>Waste Reduction and Recycling</h2>
        <p>Sustainable construction emphasizes waste reduction throughout the building lifecycle:</p>
        <p><strong>Construction Waste Management:</strong> Careful planning and material selection can reduce construction waste by up to 90%.</p>
        <p><strong>Deconstruction vs. Demolition:</strong> Planning for building end-of-life allows materials to be reused or recycled rather than sent to landfills.</p>
        
        <h2>Conclusion</h2>
        <p>Sustainable construction practices are no longer optional—they\'re essential for our planet\'s future. By adopting green building strategies, we can create structures that are not only environmentally responsible but also economically viable and healthier for occupants.</p>';
    }

    private function generateBlogContent4(): string
    {
        return '<h2>The Digital Transformation of Infrastructure</h2>
        <p>The infrastructure sector is experiencing a profound digital transformation, with technologies like IoT, AI, and BIM reshaping how we plan, design, build, and maintain critical infrastructure. This technological revolution is improving efficiency, safety, and sustainability across all infrastructure projects.</p>
        
        <h2>Internet of Things (IoT) in Infrastructure</h2>
        <p>IoT technology is creating smart infrastructure that can monitor and respond to changing conditions in real-time:</p>
        <p><strong>Smart Bridges:</strong> Sensors embedded in bridge structures monitor stress, vibration, and environmental conditions, providing early warning of potential issues and enabling predictive maintenance.</p>
        <p><strong>Intelligent Transportation Systems:</strong> IoT sensors manage traffic flow, monitor road conditions, and coordinate public transportation to reduce congestion and improve safety.</p>
        <p><strong>Water Management:</strong> Smart water systems detect leaks, monitor water quality, and optimize distribution to reduce waste and ensure reliable service.</p>
        
        <h2>Artificial Intelligence and Machine Learning</h2>
        <p>AI is revolutionizing infrastructure development through advanced analytics and automation:</p>
        <p><strong>Predictive Maintenance:</strong> Machine learning algorithms analyze sensor data to predict equipment failures before they occur, reducing downtime and maintenance costs.</p>
        <p><strong>Design Optimization:</strong> AI tools can generate thousands of design alternatives and optimize for factors like cost, energy efficiency, and structural performance.</p>
        <p><strong>Risk Assessment:</strong> AI systems analyze historical data and current conditions to identify potential risks and suggest mitigation strategies.</p>
        
        <h2>Building Information Modeling (BIM) Advancements</h2>
        <p>Modern BIM systems go beyond 3D modeling to create comprehensive digital infrastructure twins:</p>
        <p><strong>4D BIM:</strong> Adds time scheduling to 3D models, enabling visualization of construction sequences and identification of potential conflicts.</p>
        <p><strong>5D BIM:</strong> Incorporates cost information, allowing for real-time budget tracking and cost optimization.</p>
        <p><strong>6D BIM:</strong> Includes sustainability and energy performance data, supporting green building initiatives.</p>
        
        <h2>Digital Twins and Simulation</h2>
        <p>Digital twin technology creates virtual replicas of physical infrastructure assets:</p>
        <p><strong>Real-time Monitoring:</strong> Digital twins continuously sync with physical assets, providing live insights into performance and condition.</p>
        <p><strong>Scenario Testing:</strong> Engineers can simulate various conditions and stress scenarios to optimize design and maintenance strategies.</p>
        <p><strong>Lifecycle Management:</strong> Digital twins track asset performance throughout their lifecycle, supporting long-term planning and decision-making.</p>
        
        <h2>Automation and Robotics</h2>
        <p>Robotics and automation are improving safety and efficiency in infrastructure construction:</p>
        <p><strong>Autonomous Equipment:</strong> Self-driving construction vehicles can operate 24/7 with minimal human supervision, improving productivity and safety.</p>
        <p><strong>Drones and UAVs:</strong> Unmanned aerial vehicles conduct site surveys, monitor progress, and inspect hard-to-reach areas safely and efficiently.</p>
        <p><strong>3D Printing:</strong> Large-scale 3D printing is being used to create concrete structures and building components with unprecedented precision.</p>
        
        <h2>Blockchain for Infrastructure Management</h2>
        <p>Blockchain technology is enhancing transparency and efficiency in infrastructure projects:</p>
        <p><strong>Supply Chain Management:</strong> Blockchain provides immutable records of material origins and quality, improving accountability.</p>
        <p><strong>Smart Contracts:</strong> Automated contract execution reduces administrative overhead and ensures timely payments.</p>
        <p><strong>Asset Management:</strong> Blockchain-based systems maintain secure, transparent records of infrastructure assets and their maintenance history.</p>
        
        <h2>Conclusion</h2>
        <p>The integration of advanced technologies is transforming infrastructure development, creating smarter, more efficient, and more sustainable systems. As these technologies continue to evolve, they will play an increasingly central role in addressing global infrastructure challenges and creating the cities of tomorrow.</p>';
    }
}
