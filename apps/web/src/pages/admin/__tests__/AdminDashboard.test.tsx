import React from 'react';
import { render, screen, waitFor, fireEvent } from '@testing-library/react';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { BrowserRouter } from 'react-router-dom';
import { AdminDashboard } from '../AdminDashboard';
import { AuthProvider } from '../../../contexts/AuthContext';

// Mock fetch
global.fetch = jest.fn();

// Mock useNavigate
const mockNavigate = jest.fn();
jest.mock('react-router-dom', () => ({
  ...jest.requireActual('react-router-dom'),
  useNavigate: () => mockNavigate,
}));

// Mock localStorage
const mockLocalStorage = {
  getItem: jest.fn(),
  setItem: jest.fn(),
  removeItem: jest.fn(),
};
Object.defineProperty(window, 'localStorage', { value: mockLocalStorage });

const renderWithProviders = (component: React.ReactElement) => {
  const queryClient = new QueryClient({
    defaultOptions: {
      queries: { retry: false },
      mutations: { retry: false },
    },
  });

  return render(
    <QueryClientProvider client={queryClient}>
      <BrowserRouter>
        <AuthProvider>
          {component}
        </AuthProvider>
      </BrowserRouter>
    </QueryClientProvider>
  );
};

const mockDashboardData = {
  stats: {
    total_users: 150,
    total_jobs: 25,
    total_assessments: 300,
    active_premium_users: 45,
  },
  charts: {
    user_registrations: [
      { date: '2024-01-01', count: 5 },
      { date: '2024-01-02', count: 8 },
      { date: '2024-01-03', count: 12 },
    ],
    top_jobs: [
      { job_id: 1, job_name: 'Software Engineer', count: 50 },
      { job_id: 2, job_name: 'Data Scientist', count: 35 },
      { job_id: 3, job_name: 'Product Manager', count: 28 },
    ],
    premium_distribution: {
      premium: 45,
      regular: 105,
    },
  },
};

describe('AdminDashboard Component', () => {
  beforeEach(() => {
    jest.clearAllMocks();
    mockLocalStorage.getItem.mockReturnValue('mock-admin-token');
  });

  /**
   * Feature: karirai-finalization, Property 32: Dashboard displays current statistics
   * 
   * For any point in time, the dashboard should display accurate statistics 
   * matching the current database state
   * 
   * Validates: Requirements 2.2, 6.1
   */
  test('property: dashboard displays current statistics', async () => {
    (fetch as jest.Mock).mockResolvedValueOnce({
      ok: true,
      json: async () => mockDashboardData,
    });

    renderWithProviders(<AdminDashboard />);

    // Wait for data to load
    await waitFor(() => {
      expect(screen.getByText('150')).toBeInTheDocument(); // total_users
      expect(screen.getByText('25')).toBeInTheDocument(); // total_jobs
      expect(screen.getByText('300')).toBeInTheDocument(); // total_assessments
      expect(screen.getByText('45')).toBeInTheDocument(); // active_premium_users
    });

    // Verify API call was made with correct headers
    expect(fetch).toHaveBeenCalledWith('/api/admin/dashboard/stats', {
      headers: {
        'Authorization': 'Bearer mock-admin-token',
        'Content-Type': 'application/json',
      },
    });
  });

  /**
   * Feature: karirai-finalization, Property 33: Dashboard refresh updates data
   * 
   * For any dashboard state, clicking refresh should fetch and display 
   * the latest data from the server
   * 
   * Validates: Requirements 6.6
   */
  test('property: dashboard refresh updates data', async () => {
    // Initial data
    (fetch as jest.Mock).mockResolvedValueOnce({
      ok: true,
      json: async () => mockDashboardData,
    });

    renderWithProviders(<AdminDashboard />);

    await waitFor(() => {
      expect(screen.getByText('150')).toBeInTheDocument();
    });

    // Updated data
    const updatedData = {
      ...mockDashboardData,
      stats: {
        ...mockDashboardData.stats,
        total_users: 175, // Updated value
      },
    };

    (fetch as jest.Mock).mockResolvedValueOnce({
      ok: true,
      json: async () => updatedData,
    });

    // Click refresh button
    fireEvent.click(screen.getByText('Refresh'));

    // Wait for updated data
    await waitFor(() => {
      expect(screen.getByText('175')).toBeInTheDocument();
    });

    // Verify API was called twice (initial + refresh)
    expect(fetch).toHaveBeenCalledTimes(2);
  });

  /**
   * Feature: karirai-finalization, Property 34: Charts display data correctly
   * 
   * For any chart data, the visualization should accurately represent 
   * the underlying data values
   * 
   * Validates: Requirements 6.2, 6.3
   */
  test('property: charts display data correctly', async () => {
    (fetch as jest.Mock).mockResolvedValueOnce({
      ok: true,
      json: async () => mockDashboardData,
    });

    renderWithProviders(<AdminDashboard />);

    await waitFor(() => {
      // Check top jobs are displayed
      expect(screen.getByText('Software Engineer')).toBeInTheDocument();
      expect(screen.getByText('50 matches')).toBeInTheDocument();
      expect(screen.getByText('Data Scientist')).toBeInTheDocument();
      expect(screen.getByText('35 matches')).toBeInTheDocument();
    });

    // Check premium distribution
    await waitFor(() => {
      expect(screen.getByText('Premium Users')).toBeInTheDocument();
      expect(screen.getByText('Regular Users')).toBeInTheDocument();
    });
  });

  /**
   * Test loading state
   */
  test('shows loading state while fetching data', () => {
    // Mock a pending promise
    (fetch as jest.Mock).mockReturnValueOnce(new Promise(() => {}));

    renderWithProviders(<AdminDashboard />);

    expect(screen.getByText('Loading dashboard...')).toBeInTheDocument();
  });

  /**
   * Test error state
   */
  test('shows error state when API fails', async () => {
    (fetch as jest.Mock).mockRejectedValueOnce(new Error('API Error'));

    renderWithProviders(<AdminDashboard />);

    await waitFor(() => {
      expect(screen.getByText('Error Loading Dashboard')).toBeInTheDocument();
      expect(screen.getByText('Failed to load dashboard data. Please try again.')).toBeInTheDocument();
    });

    // Test retry functionality
    (fetch as jest.Mock).mockResolvedValueOnce({
      ok: true,
      json: async () => mockDashboardData,
    });

    fireEvent.click(screen.getByText('Retry'));

    await waitFor(() => {
      expect(screen.getByText('150')).toBeInTheDocument();
    });
  });

  /**
   * Test logout functionality
   */
  test('handles logout correctly', async () => {
    (fetch as jest.Mock)
      .mockResolvedValueOnce({
        ok: true,
        json: async () => mockDashboardData,
      })
      .mockResolvedValueOnce({
        ok: true,
        json: async () => ({ message: 'Logged out successfully' }),
      });

    renderWithProviders(<AdminDashboard />);

    await waitFor(() => {
      expect(screen.getByText('150')).toBeInTheDocument();
    });

    // Click logout
    fireEvent.click(screen.getByText('Logout'));

    await waitFor(() => {
      // Verify logout API call
      expect(fetch).toHaveBeenCalledWith('/api/admin/logout', {
        method: 'POST',
        headers: {
          'Authorization': 'Bearer mock-admin-token',
          'Content-Type': 'application/json',
        },
      });
    });

    // Verify localStorage cleanup
    expect(mockLocalStorage.removeItem).toHaveBeenCalledWith('admin_token');
    expect(mockLocalStorage.removeItem).toHaveBeenCalledWith('admin_user');

    // Verify navigation to login
    expect(mockNavigate).toHaveBeenCalledWith('/admin/login');
  });

  /**
   * Test empty data handling
   */
  test('handles empty data gracefully', async () => {
    const emptyData = {
      stats: {
        total_users: 0,
        total_jobs: 0,
        total_assessments: 0,
        active_premium_users: 0,
      },
      charts: {
        user_registrations: [],
        top_jobs: [],
        premium_distribution: { premium: 0, regular: 0 },
      },
    };

    (fetch as jest.Mock).mockResolvedValueOnce({
      ok: true,
      json: async () => emptyData,
    });

    renderWithProviders(<AdminDashboard />);

    await waitFor(() => {
      // Should show zeros
      const zeros = screen.getAllByText('0');
      expect(zeros.length).toBeGreaterThan(0);
    });
  });
});
