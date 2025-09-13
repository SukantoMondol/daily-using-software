# Production Dashboard

A comprehensive Laravel 11 application for manufacturing production monitoring and analytics, built with Bootstrap 5.5 for a beautiful, responsive interface.

## Features

### 🏭 **Production Monitoring**
- Real-time production data tracking
- Machine performance analytics
- Achievement percentage monitoring
- Downtime analysis

### 📊 **Dashboard & Analytics**
- Interactive KPI cards
- Chart.js visualizations (Bar & Pie charts)
- DataTables integration for advanced filtering
- Responsive design for all devices

### 🔧 **Machine Management**
- Section-based machine organization
- Standard vs actual performance comparison
- Maintenance request tracking
- Manpower utilization monitoring

### 📈 **Reporting & Export**
- Date range filtering (Daily, Weekly, Monthly, Yearly)
- Shift-based reporting (Day/Night)
- CSV export functionality
- Advanced search and filtering

### 🎨 **Beautiful UI/UX**
- Modern Bootstrap 5.5 design
- Gradient sidebar navigation
- Responsive mobile-friendly layout
- Interactive charts and tables

## Installation

### Prerequisites
- PHP 8.2 or higher
- MySQL 5.7 or higher
- Composer
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone/Download the project**
   ```bash
   cd /Applications/XAMPP/xamppfiles/htdocs/daily
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Setup**
   - Create a MySQL database named `production_dashboard`
   - Update `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=production_dashboard
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the Application**
   ```bash
   php artisan serve
   ```

7. **Access the Application**
   Open your browser and navigate to: `http://localhost:8000`

## Database Structure

### Tables
- **sections**: Manufacturing sections (CASHROLL, ENVELOPE, etc.)
- **machines**: Individual machines with standard specifications
- **production_reports**: Daily production data with all metrics

### Sample Data
The seeder includes:
- 6 manufacturing sections
- 42+ machines across all sections
- 30 days of sample production data
- Realistic performance variations

## Usage

### Dashboard
- **KPI Cards**: View total production, achievement %, downtime %, and manpower utilization
- **Filters**: Use date range, shift, section, and machine filters
- **Charts**: Interactive bar charts for production comparison and pie charts for achievement distribution
- **Data Table**: Sortable, searchable table with all production reports

### Adding Reports
1. Click "Add Report" in the sidebar
2. Select section and machine
3. Choose date and shift
4. Fill in all production metrics
5. Save the report

### Filtering Data
- **Date Presets**: Quick filters for Week, Month, Year
- **Custom Range**: Select specific start and end dates
- **Section/Machine**: Filter by specific manufacturing areas
- **Shift**: Separate day and night shift data

### Exporting Data
- Click "Export CSV" to download filtered data
- Includes all report fields in spreadsheet format
- Perfect for further analysis in Excel

## Technical Details

### Framework & Libraries
- **Laravel 11**: PHP framework
- **Bootstrap 5.5**: UI framework
- **Chart.js**: Interactive charts
- **DataTables**: Advanced table functionality
- **jQuery**: JavaScript interactions

### Key Features
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Real-time Updates**: AJAX-powered filtering
- **Data Validation**: Comprehensive form validation
- **Performance Optimized**: Efficient database queries
- **Clean Code**: Well-structured MVC architecture

### File Structure
```
app/
├── Http/Controllers/
│   ├── DashboardController.php
│   └── ReportsController.php
├── Models/
│   ├── Section.php
│   ├── Machine.php
│   └── ProductionReport.php
resources/views/
├── layouts/app.blade.php
├── dashboard.blade.php
└── reports/
    ├── index.blade.php
    ├── create.blade.php
    └── edit.blade.php
database/
├── migrations/
└── seeders/DatabaseSeeder.php
```

## Customization

### Adding New Sections
1. Add section to the seeder
2. Create machines for the section
3. The UI will automatically include the new section

### Modifying Metrics
1. Update the migration files
2. Modify the models and controllers
3. Update the views to include new fields

### Styling Changes
- Modify CSS in `resources/views/layouts/app.blade.php`
- Bootstrap classes can be customized
- Chart colors can be adjusted in the controller

## Support

For any issues or questions:
1. Check the Laravel logs in `storage/logs/`
2. Verify database connections
3. Ensure all dependencies are installed
4. Check file permissions

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Production Dashboard** - Streamline your manufacturing operations with powerful analytics and beautiful visualizations! 🚀



# daily-using-software
